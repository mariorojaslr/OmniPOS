<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Models\Turno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * Clase ReceptionistController
 * Controla la sala de espera y recepción clínica con búsqueda inteligente por DNI/Nombre y auditoría de puntualidad.
 */
class ReceptionistController extends Controller
{
    /**
     * Mostrar la pantalla principal del Hub de Recepción.
     */
    public function index()
    {
        $empresa = Auth::user()->empresa;
        return view('empresa.turnos.recepcion', compact('empresa'));
    }

    /**
     * Búsqueda en tiempo real (asíncrona) con filtro Fuzzy Multivariable y análisis de puntualidad.
     */
    public function search(Request $request)
    {
        $empresaId = Auth::user()->empresa_id;
        $search = trim($request->input('search'));

        // Query base para turnos de HOY
        $query = Turno::where('empresa_id', $empresaId)
            ->whereDate('fecha', Carbon::today())
            ->with(['cliente', 'user', 'studies']);

        // Algoritmo Fuzzy Multivariable
        if (!empty($search)) {
            $terms = array_filter(explode(' ', $search)); // Dividir por espacios

            foreach ($terms as $term) {
                $query->where(function ($q) use ($term) {
                    $q->whereHas('cliente', function ($qc) use ($term) {
                        $qc->where('name', 'like', "%{$term}%")
                           ->orWhere('document', 'like', "%{$term}%")
                           ->orWhere('phone', 'like', "%{$term}%")
                           ->orWhere('email', 'like', "%{$term}%");
                    })
                    ->orWhereHas('user', function ($qd) use ($term) {
                        $qd->where('name', 'like', "%{$term}%");
                    });
                });
            }
        }

        $turnos = $query->orderBy('hora_inicio', 'asc')->get();

        // Mapear los turnos para la interfaz dinámica
        $data = $turnos->map(function ($turno) {
            $horaTurno = Carbon::parse($turno->hora_inicio);
            $horaArribo = $turno->hora_arribo ? Carbon::parse($turno->hora_arribo) : null;
            
            $puntualidad = 'Pendiente';
            $puntualidadClass = 'bg-secondary text-white';

            if ($horaArribo) {
                // Calcular diferencia en minutos (positivo si es tarde, negativo si es temprano)
                $diffInMinutes = $horaTurno->diffInMinutes($horaArribo, false);
                
                if (abs($diffInMinutes) <= 15) {
                    $puntualidad = 'A tiempo';
                    $puntualidadClass = 'bg-success text-white';
                } elseif ($diffInMinutes > 15) {
                    $puntualidad = 'Tarde (' . $diffInMinutes . ' min)';
                    $puntualidadClass = 'bg-danger text-white';
                } else {
                    $puntualidad = 'Temprano (' . abs($diffInMinutes) . ' min)';
                    $puntualidadClass = 'bg-primary text-white';
                }
            }

            return [
                'id' => $turno->id,
                'client_id' => $turno->client_id,
                'paciente_nombre' => $turno->cliente?->name ?? $turno->cliente_nombre_manual ?? 'Paciente Sin Nombre',
                'paciente_documento' => $turno->cliente?->document ?? 'S/D',
                'paciente_telefono' => $turno->cliente?->phone ?? 'S/D',
                'paciente_email' => $turno->cliente?->email ?? 'S/D',
                'obra_social' => $turno->obraSocial?->nombre ?? $turno->cliente?->obraSocial?->nombre ?? 'Particular',
                'doctor_id' => $turno->user_id,
                'doctor_nombre' => $turno->user?->name ?? 'Médico Asignado',
                'consultorio' => $turno->user?->consultorio ?? 'Sin consultorio',
                'hora_turno' => Carbon::parse($turno->hora_inicio)->format('H:i'),
                'hora_arribo' => $turno->hora_arribo ? Carbon::parse($turno->hora_arribo)->format('H:i') : null,
                'estado_cola' => $turno->estado_cola ?? 'pendiente',
                'puntualidad' => $puntualidad,
                'puntualidad_class' => $puntualidadClass,
                'notas' => $turno->notas ?? '',
                'cobrado' => !empty($turno->venta_id),
                'checkout_url' => route('empresa.turnos.checkout', $turno->id),
                'history_url' => $turno->client_id ? route('empresa.medical_records.patient_history', $turno->client_id) : null,
                'whatsapp_url' => $turno->whatsapp_link,
                'estudios' => $turno->studies->map(function ($st) {
                    return [
                        'id' => $st->id,
                        'file_path' => $st->file_path,
                        'url' => \App\Http\Controllers\Empresa\MedicalRecordController::resolveStudyUrl($st->file_path),
                        'file_name' => $st->file_name
                    ];
                })
            ];
        });

        return response()->json([
            'success' => true,
            'turnos' => $data
        ]);
    }

    /**
     * Marcar el arribo físico en recepción (UX Cero Clics).
     */
    public function markArrival($id)
    {
        $empresaId = Auth::user()->empresa_id;

        $turno = Turno::where('id', $id)
            ->where('empresa_id', $empresaId)
            ->firstOrFail();

        $turno->hora_arribo = Carbon::now()->format('H:i:s');
        $turno->estado_cola = 'sala_espera';
        $turno->save();

        try {
            $pac = $turno->cliente?->name ?? $turno->cliente_nombre_manual ?? 'Paciente';
            \App\Models\ActivityLog::log("Recepción fichó arribo de {$pac} (Turno #{$turno->id})", $turno);
        } catch (\Throwable $e) {
            // No interrumpir flujo si falla el registro de actividad
        }

        return response()->json([
            'success' => true,
            'message' => 'Llegada registrada con éxito. Paciente ingresado a Sala de Espera.'
        ]);
    }

    /**
     * Actualizar el estado de cola del paciente en tiempo real (pendiente, sala_espera, llamado, en_consulta, finalizado, ausente).
     */
    public function updateQueueState($id, Request $request)
    {
        $empresaId = Auth::user()->empresa_id;
        $request->validate([
            'estado_cola' => 'required|string|in:pendiente,sala_espera,llamado,en_consulta,finalizado,ausente'
        ]);

        $turno = Turno::where('id', $id)
            ->where('empresa_id', $empresaId)
            ->firstOrFail();

        $turno->estado_cola = $request->estado_cola;
        $turno->save();

        try {
            $pac = $turno->cliente?->name ?? $turno->cliente_nombre_manual ?? 'Paciente';
            \App\Models\ActivityLog::log("Recepción cambió estado de {$pac} a '{$request->estado_cola}'", $turno);
        } catch (\Throwable $e) {
        }

        return response()->json([
            'success' => true,
            'message' => 'Estado de cola actualizado correctamente.'
        ]);
    }

    /**
     * Guarda el archivo físico priorizando el servidor especial de datos pesados con respaldo local seguro.
     */
    private function storeStudyFile(\Illuminate\Http\UploadedFile $file, int $empresaId): string
    {
        try {
            $bunnyKey = (string) config('filesystems.disks.bunny_storage.api_key', '');
            if ($bunnyKey !== '') {
                $stored = $file->store("studies/empresa_{$empresaId}", 'bunny_storage');
                if ($stored) {
                    return 'bunny:' . ltrim($stored, '/');
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Respaldo local al subir estudio en recepción: ' . $e->getMessage());
        }

        $stored = $file->store("studies/empresa_{$empresaId}", 'public');
        return 'local:' . ltrim($stored, '/');
    }

    /**
     * Cargar y digitalizar un estudio/documentación entregada por el paciente en recepción (vinculado a un turno).
     */
    public function uploadStudy(Request $request, $turnoId)
    {
        $request->validate([
            'file' => 'required|file|max:15360', // Máximo 15MB
            'tipo_estudio' => 'nullable|string|max:60',
            'observacion' => 'nullable|string|max:180',
        ]);

        $empresaId = Auth::user()->empresa_id;
        $turno = Turno::where('id', $turnoId)
            ->where('empresa_id', $empresaId)
            ->with('cliente')
            ->firstOrFail();

        $file = $request->file('file');
        $tipo = trim((string) $request->input('tipo_estudio', ''));
        $obs = trim((string) $request->input('observacion', ''));
        $nombreBase = $file->getClientOriginalName();
        $etiqueta = trim(($tipo !== '' ? "[{$tipo}] " : '') . ($obs !== '' ? "{$obs} — " : '') . $nombreBase);
        $path = $this->storeStudyFile($file, $empresaId);

        $study = \App\Models\ClientStudy::create([
            'empresa_id' => $empresaId,
            'client_id' => $turno->client_id,
            'turno_id' => $turno->id,
            'file_name' => mb_substr($etiqueta, 0, 240),
            'file_path' => $path,
            'file_size' => $file->getSize(),
        ]);

        try {
            $pac = $turno->cliente?->name ?? $turno->cliente_nombre_manual ?? 'Paciente';
            \App\Models\ActivityLog::log("Recepción digitalizó estudio para {$pac}: {$study->file_name}", $study);
        } catch (\Throwable $e) {
        }

        return response()->json([
            'success' => true,
            'message' => 'Estudio digitalizado y enviado automáticamente a la Historia Clínica del paciente.',
            'study' => $study,
            'url' => \App\Http\Controllers\Empresa\MedicalRecordController::resolveStudyUrl($study->file_path),
        ]);
    }

    /**
     * Buscar cualquier paciente de la clínica desde Recepción (para cargar estudios sin turno previo).
     */
    public function searchPatients(Request $request)
    {
        $empresaId = Auth::user()->empresa_id;
        $q = trim((string) $request->input('q', ''));

        $query = \App\Models\Client::where('empresa_id', $empresaId)->with('obraSocial');
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('document', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $patients = $query->orderBy('name')->limit(15)->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'document' => $p->document ?? 'S/D',
                'obra_social' => $p->obraSocial?->nombre ?? 'Particular',
            ];
        });

        return response()->json(['success' => true, 'patients' => $patients]);
    }

    /**
     * Digitalizar y adjuntar un estudio a CUALQUIER paciente sin necesidad de turno del día.
     */
    public function uploadPatientStudy(Request $request, $clientId)
    {
        $request->validate([
            'file' => 'required|file|max:15360',
            'tipo_estudio' => 'nullable|string|max:60',
            'observacion' => 'nullable|string|max:180',
        ]);

        $empresaId = Auth::user()->empresa_id;
        $client = \App\Models\Client::where('id', $clientId)
            ->where('empresa_id', $empresaId)
            ->firstOrFail();

        $file = $request->file('file');
        $tipo = trim((string) $request->input('tipo_estudio', 'Estudio'));
        $obs = trim((string) $request->input('observacion', ''));
        $etiqueta = trim(($tipo !== '' ? "[{$tipo}] " : '') . ($obs !== '' ? "{$obs} — " : '') . $file->getClientOriginalName());
        $path = $this->storeStudyFile($file, $empresaId);

        $study = \App\Models\ClientStudy::create([
            'empresa_id' => $empresaId,
            'client_id' => $client->id,
            'turno_id' => null,
            'file_name' => mb_substr($etiqueta, 0, 240),
            'file_path' => $path,
            'file_size' => $file->getSize(),
        ]);

        try {
            \App\Models\ActivityLog::log("Recepción cargó estudio sin turno para {$client->name}: {$study->file_name}", $study);
        } catch (\Throwable $e) {
        }

        return response()->json([
            'success' => true,
            'message' => "Estudio cargado y disponible inmediatamente en la Historia Clínica de {$client->name}.",
            'study' => $study,
            'url' => \App\Http\Controllers\Empresa\MedicalRecordController::resolveStudyUrl($study->file_path),
        ]);
    }

    /**
     * Guardar nota de admisión / pre-consulta de recepción en el turno (obra social, orden entregada, acompañante, etc.).
     */
    public function saveAdmissionNote(Request $request, $id)
    {
        $request->validate([
            'nota' => 'required|string|max:500',
        ]);

        $empresaId = Auth::user()->empresa_id;
        $turno = Turno::where('id', $id)
            ->where('empresa_id', $empresaId)
            ->with('cliente')
            ->firstOrFail();

        $prefijo = '[Recepción ' . now()->format('H:i') . '] ';
        $notaNueva = $prefijo . trim($request->nota);
        $turno->notas = trim(($turno->notas ? $turno->notas . "\n" : '') . $notaNueva);
        $turno->save();

        try {
            $pac = $turno->cliente?->name ?? $turno->cliente_nombre_manual ?? 'Paciente';
            \App\Models\ActivityLog::log("Nota de admisión en turno de {$pac}: " . trim($request->nota), $turno);
        } catch (\Throwable $e) {
        }

        return response()->json([
            'success' => true,
            'message' => 'Nota de admisión registrada correctamente.',
            'notas' => $turno->notas,
        ]);
    }

    /**
     * Devuelve la bitácora consolidada de movimientos de recepción del día (estudios subidos, arribos y cobros).
     */
    public function dailyMovements()
    {
        $empresaId = Auth::user()->empresa_id;
        $hoy = Carbon::today();

        // Estudios digitalizados hoy por recepción
        $estudiosHoy = \App\Models\ClientStudy::where('empresa_id', $empresaId)
            ->whereDate('created_at', $hoy)
            ->with('patient')
            ->latest()
            ->limit(25)
            ->get()
            ->map(function ($st) {
                return [
                    'tipo' => 'estudio',
                    'hora' => $st->created_at->format('H:i'),
                    'paciente' => $st->patient?->name ?? 'Paciente',
                    'detalle' => $st->file_name,
                    'url' => \App\Http\Controllers\Empresa\MedicalRecordController::resolveStudyUrl($st->file_path),
                ];
            });

        // Turnos con arribo fichado hoy
        $arribosHoy = Turno::where('empresa_id', $empresaId)
            ->whereDate('fecha', $hoy)
            ->whereNotNull('hora_arribo')
            ->with(['cliente', 'user'])
            ->orderByDesc('hora_arribo')
            ->limit(25)
            ->get()
            ->map(function ($t) {
                return [
                    'tipo' => 'arribo',
                    'hora' => Carbon::parse($t->hora_arribo)->format('H:i'),
                    'paciente' => $t->cliente?->name ?? $t->cliente_nombre_manual ?? 'Paciente',
                    'detalle' => 'Ingresado para ' . ($t->user?->name ?? 'Profesional') . ' (' . ($t->estado_cola ?? 'sala_espera') . ')',
                    'url' => null,
                ];
            });

        // Cobros / coseguros registrados hoy en la clínica
        $cobrosHoy = \App\Models\Venta::where('empresa_id', $empresaId)
            ->whereDate('created_at', $hoy)
            ->latest()
            ->limit(15)
            ->get()
            ->map(function ($v) {
                return [
                    'tipo' => 'cobro',
                    'hora' => $v->created_at->format('H:i'),
                    'paciente' => 'Caja / Coseguro #' . $v->id,
                    'detalle' => 'Cobro registrado por $' . number_format((float) ($v->total_con_iva ?? 0), 0, ',', '.'),
                    'url' => null,
                ];
            });

        $movimientos = $estudiosHoy->concat($arribosHoy)->concat($cobrosHoy)
            ->sortByDesc('hora')
            ->values();

        return response()->json([
            'success' => true,
            'resumen' => [
                'estudios_hoy' => $estudiosHoy->count(),
                'arribos_hoy' => $arribosHoy->count(),
                'cobros_hoy' => $cobrosHoy->count(),
            ],
            'movimientos' => $movimientos,
        ]);
    }

    /**
     * Obtener estudios cargados para un turno específico.
     */
    public function getStudies($turnoId)
    {
        $empresaId = Auth::user()->empresa_id;
        $studies = \App\Models\ClientStudy::where('turno_id', $turnoId)
            ->where('empresa_id', $empresaId)
            ->get();

        return response()->json([
            'success' => true,
            'studies' => $studies
        ]);
    }

    /**
     * Actualizar el consultorio asignado a un médico en tiempo real.
     */
    public function updateDoctorOffice(Request $request, $doctorId)
    {
        $request->validate([
            'consultorio' => 'required|string|max:50'
        ]);

        $doctor = \App\Models\User::where('id', $doctorId)
            ->where('empresa_id', Auth::user()->empresa_id)
            ->firstOrFail();

        $doctor->consultorio = $request->consultorio;
        $doctor->save();

        return response()->json([
            'success' => true,
            'message' => 'Consultorio del médico actualizado con éxito.'
        ]);
    }
}
