<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $empresaId = Auth::user()->empresa_id;
        $search = $request->input('search');

        $query = Client::where('empresa_id', $empresaId)
            ->withCount('medicalRecords')
            ->with(['latestMedicalRecord.doctor', 'obraSocial']);

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('document', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('name', 'asc')->paginate(15);

        return view('empresa.medical_records.index', compact('patients', 'search'));
    }

    public function create(Request $request)
    {
        $empresaId = Auth::user()->empresa_id;
        $patients = Client::where('empresa_id', $empresaId)->get();
        $selectedPatientId = $request->query('patient_id');

        // Obtener profesionales y servicios médicos para permitir agendar el próximo turno directamente
        $profesionales = \App\Models\User::where('empresa_id', $empresaId)->where('activo', true)->get();
        $servicios = \App\Models\Servicio::where('empresa_id', $empresaId)->where('activo', true)->get();

        // Arrastrar el odontograma acumulado, mapas acumulados de Kinesiología/Traumatología, resumen interdisciplinario y estudios cargados por recepción
        $odontogramaAcumulado = [];
        $kineMapaAcumulado = [];
        $traumaMapaAcumulado = [];
        $resumenInterdisciplinario = null;
        $receptionStudies = collect();
        if ($selectedPatientId) {
            $patient = Client::where('empresa_id', $empresaId)->find($selectedPatientId);
            if ($patient) {
                $odontogramaAcumulado = $this->getPatientConsolidatedOdontograma($patient->id);
                // Resumen directo para la carga inicial
                $resumenInterdisciplinario = json_decode($this->apiPatientInterdisciplinarySummary($patient->id)->getContent(), true);
                $kineMapaAcumulado = $resumenInterdisciplinario['consolidated_kine_map'] ?? [];
                $traumaMapaAcumulado = $resumenInterdisciplinario['consolidated_trauma_map'] ?? [];
                $receptionStudies = \App\Models\ClientStudy::where('empresa_id', $empresaId)
                    ->where('client_id', $patient->id)
                    ->latest()
                    ->get();
            }
        }

        return view('empresa.medical_records.create', compact(
            'patients',
            'selectedPatientId',
            'odontogramaAcumulado',
            'kineMapaAcumulado',
            'traumaMapaAcumulado',
            'resumenInterdisciplinario',
            'receptionStudies',
            'profesionales',
            'servicios'
        ));
    }

    /**
     * Obtiene el odontograma consolidado acumulado a lo largo de todas las evoluciones del paciente
     */
    public function getPatientConsolidatedOdontograma($patientId)
    {
        $records = MedicalRecord::where('client_id', $patientId)
            ->where('empresa_id', Auth::user()->empresa_id)
            ->oldest()
            ->get();

        $consolidado = [];
        foreach ($records as $r) {
            $data = $r->specialized_data ?? [];
            if (is_string($data)) {
                $data = json_decode($data, true) ?? [];
            }
            if (!empty($data['odontograma']) && is_array($data['odontograma'])) {
                foreach ($data['odontograma'] as $pieza => $info) {
                    $consolidado[$pieza] = $info;
                }
            }
        }

        return $consolidado;
    }

    /**
     * Endpoint API JSON para obtener el odontograma acumulado al cambiar de paciente en tiempo real
     */
    public function apiPatientOdontograma($patientId)
    {
        $consolidado = $this->getPatientConsolidatedOdontograma($patientId);
        return response()->json([
            'patient_id' => $patientId,
            'odontograma' => $consolidado
        ]);
    }

    /**
     * Endpoint API JSON que devuelve el resumen de actividades interdisciplinarias del paciente.
     * Detecta si el paciente tiene historial en Odontología, Cardiología, Kinesiología o Clínica General.
     */
    public function apiPatientInterdisciplinarySummary($patientId)
    {
        $records = MedicalRecord::where('client_id', $patientId)
            ->where('empresa_id', Auth::user()->empresa_id)
            ->with('doctor')
            ->latest()
            ->get();

        $summary = [
            'has_odonto' => false,
            'has_cardio' => false,
            'has_kine' => false,
            'has_trauma' => false,
            'has_clinica' => false,
            'odonto_count' => 0,
            'cardio_count' => 0,
            'kine_count' => 0,
            'trauma_count' => 0,
            'clinica_count' => 0,
            'last_odonto' => null,
            'last_cardio' => null,
            'last_kine' => null,
            'last_trauma' => null,
            'last_clinica' => null,
            'consolidated_odontograma' => [],
            'consolidated_kine_map' => [],
            'consolidated_trauma_map' => [],
            'reception_studies' => [],
        ];

        foreach ($records as $r) {
            $data = $r->specialized_data ?? [];
            if (is_string($data)) {
                $data = json_decode($data, true) ?? [];
            }
            if (!is_array($data)) $data = [];

            $docName = $r->doctor ? $r->doctor->name : 'Profesional';
            $dateStr = $r->created_at->format('d/m/Y');

            // 1. Odontología
            if (!empty($data['odontograma']) && is_array($data['odontograma']) && count($data['odontograma']) > 0) {
                $summary['has_odonto'] = true;
                $summary['odonto_count']++;
                if (!$summary['last_odonto']) {
                    $summary['last_odonto'] = [
                        'date' => $dateStr,
                        'doctor' => $docName,
                        'diagnosis' => $r->diagnosis,
                        'treatment' => $r->treatment,
                        'piezas_count' => count($data['odontograma'])
                    ];
                }
                foreach ($data['odontograma'] as $p => $info) {
                    if (!isset($summary['consolidated_odontograma'][$p])) {
                        $summary['consolidated_odontograma'][$p] = $info;
                    }
                }
            }

            // 2. Cardiología
            $c = $data['cardio'] ?? [];
            if (!empty($c['riesgo_cardiovascular']) || !empty($c['nyha']) || !empty($c['ecg_ritmo']) || !empty($c['fevi']) || !empty($c['hallazgos'])) {
                $summary['has_cardio'] = true;
                $summary['cardio_count']++;
                if (!$summary['last_cardio']) {
                    $summary['last_cardio'] = [
                        'date' => $dateStr,
                        'doctor' => $docName,
                        'riesgo' => $c['riesgo_cardiovascular'] ?? '',
                        'nyha' => $c['nyha'] ?? '',
                        'ecg' => $c['ecg_ritmo'] ?? '',
                        'fevi' => $c['fevi'] ?? '',
                        'hallazgos' => $c['hallazgos'] ?? '',
                        'diagnosis' => $r->diagnosis,
                    ];
                }
            }

            // 3. Kinesiología
            $k = $data['kinesio'] ?? [];
            if (!empty($k['region']) || (isset($k['eva']) && $k['eva'] !== '') || !empty($k['rom']) || !empty($k['plan']) || !empty($k['mapa_corporal'])) {
                $summary['has_kine'] = true;
                $summary['kine_count']++;
                if (!$summary['last_kine']) {
                    $summary['last_kine'] = [
                        'date' => $dateStr,
                        'doctor' => $docName,
                        'region' => $k['region'] ?? '',
                        'eva' => $k['eva'] ?? '',
                        'rom' => $k['rom'] ?? '',
                        'plan' => $k['plan'] ?? '',
                        'diagnosis' => $r->diagnosis,
                    ];
                }
                if (!empty($k['mapa_corporal']) && is_array($k['mapa_corporal'])) {
                    foreach ($k['mapa_corporal'] as $zKey => $zVal) {
                        if (!isset($summary['consolidated_kine_map'][$zKey])) {
                            $summary['consolidated_kine_map'][$zKey] = $zVal;
                        }
                    }
                }
            }

            // 4. Traumatología y Ortopedia
            $t = $data['traumatologia'] ?? [];
            if (!empty($t['zona']) || !empty($t['mecanismo']) || !empty($t['imagenes']) || !empty($t['conducta']) || !empty($t['mapa_oseo'])) {
                $summary['has_trauma'] = true;
                $summary['trauma_count']++;
                if (!$summary['last_trauma']) {
                    $summary['last_trauma'] = [
                        'date' => $dateStr,
                        'doctor' => $docName,
                        'zona' => $t['zona'] ?? '',
                        'lateralidad' => $t['lateralidad'] ?? '',
                        'mecanismo' => $t['mecanismo'] ?? '',
                        'inmovilizacion' => $t['inmovilizacion'] ?? '',
                        'imagenes' => $t['imagenes'] ?? '',
                        'conducta' => $t['conducta'] ?? '',
                        'diagnosis' => $r->diagnosis,
                    ];
                }
                if (!empty($t['mapa_oseo']) && is_array($t['mapa_oseo'])) {
                    foreach ($t['mapa_oseo'] as $zKey => $zVal) {
                        if (!isset($summary['consolidated_trauma_map'][$zKey])) {
                            $summary['consolidated_trauma_map'][$zKey] = $zVal;
                        }
                    }
                }
            }

            // 5. Clínica General (Signos vitales o diagnóstico clínico)
            $v = $data['vitals'] ?? [];
            if (!empty($v['sys']) || !empty($v['dia']) || !empty($v['glucose']) || !empty($v['heart']) || !empty($v['weight']) || !empty($v['spo2']) || !empty($v['temp'])) {
                $summary['has_clinica'] = true;
                $summary['clinica_count']++;
                if (!$summary['last_clinica']) {
                    $summary['last_clinica'] = [
                        'date' => $dateStr,
                        'doctor' => $docName,
                        'vitals' => $v,
                        'diagnosis' => $r->diagnosis,
                    ];
                }
            }
        }

        // Adjuntar estudios digitalizados por Recepción para que el médico los vea al instante al abrir la consulta
        $studies = \App\Models\ClientStudy::where('empresa_id', Auth::user()->empresa_id)
            ->where('client_id', $patientId)
            ->latest()
            ->limit(15)
            ->get();

        foreach ($studies as $st) {
            $url = self::resolveStudyUrl($st->file_path);
            $summary['reception_studies'][] = [
                'id' => $st->id,
                'file_name' => $st->file_name,
                'url' => $url,
                'date' => $st->created_at ? $st->created_at->format('d/m/Y H:i') : '',
                'size_kb' => $st->file_size ? round($st->file_size / 1024) : null,
            ];
        }

        return response()->json($summary);
    }

    /**
     * Resuelve de forma universal la URL de un estudio digitalizado en recepción o clínica
     * (compatible con servidor de datos pesados y almacenamiento local vía local.media).
     */
    public static function resolveStudyUrl(?string $path): string
    {
        if (empty($path)) return '#';
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, 'bunny:')) {
            return rtrim((string) config('filesystems.disks.bunny_storage.url'), '/') . '/' . ltrim(substr($path, 6), '/');
        }
        if (str_starts_with($path, 'local:')) {
            return route('local.media', ['path' => ltrim(substr($path, 6), '/')]);
        }
        if (str_starts_with($path, 'storage/')) {
            return route('local.media', ['path' => ltrim(substr($path, 8), '/')]);
        }
        return route('local.media', ['path' => ltrim($path, '/')]);
    }

    /**
     * Búsqueda rápida de cualquier paciente sin turno previo (para que el médico pueda
     * revisar historias clínicas tranquilo fuera de agenda o iniciar atención espontánea).
     */
    public function quickPatientSearch(Request $request)
    {
        $empresaId = Auth::user()->empresa_id;
        $q = trim((string) $request->input('q', ''));

        $query = Client::where('empresa_id', $empresaId)
            ->withCount('medicalRecords')
            ->with(['obraSocial', 'latestMedicalRecord']);

        if ($q !== '') {
            $terms = array_filter(explode(' ', $q));
            foreach ($terms as $term) {
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('document', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            }
        }

        $patients = $query->orderBy('name')->limit(12)->get();

        $results = $patients->map(function ($p) use ($empresaId) {
            $studiesCount = \App\Models\ClientStudy::where('empresa_id', $empresaId)
                ->where('client_id', $p->id)
                ->count();

            return [
                'id' => $p->id,
                'name' => $p->name,
                'document' => $p->document ?? 'Sin DNI',
                'phone' => $p->phone ?? '',
                'obra_social' => $p->obraSocial?->nombre ?? 'Particular',
                'records_count' => $p->medical_records_count ?? 0,
                'studies_count' => $studiesCount,
                'last_visit' => $p->latestMedicalRecord?->created_at?->format('d/m/Y') ?? 'Sin visitas',
                'history_url' => route('empresa.medical_records.patient_history', $p->id),
                'create_url' => route('empresa.medical_records.create', ['patient_id' => $p->id]),
            ];
        });

        return response()->json([
            'success' => true,
            'patients' => $results,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id'        => 'required|exists:clients,id',
            'specialty'       => 'nullable|string|max:255',
            'reason_for_visit' => 'nullable|string|max:500',
            'diagnosis'        => 'nullable|string',
            'treatment'        => 'nullable|string',
            'internal_notes'   => 'nullable|string',
        ]);

        $record = MedicalRecord::create([
            'empresa_id'       => Auth::user()->empresa_id,
            'client_id'        => $request->client_id,
            'user_id'          => Auth::id(), // El médico que atiende
            'specialty'       => $request->specialty,
            'reason_for_visit' => $request->reason_for_visit,
            'diagnosis'        => $request->diagnosis,
            'treatment'        => $request->treatment,
            'internal_notes'   => $request->internal_notes,
            'specialized_data' => $request->has('specialized_data') ? json_decode($request->specialized_data, true) : null,
        ]);

        // Procesar Adjuntos (Radiografías, estudios, etc.) -> Bunny.net
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('medical_records/' . $record->id, 'bunny_storage');
                \App\Models\MedicalRecordAttachment::create([
                    'medical_record_id' => $record->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // Programar Próximo Turno de forma directa desde la Consulta Médica si fue solicitado
        if ($request->filled('proximo_turno_activo') && $request->proximo_turno_activo == '1' && $request->filled('proximo_turno_fecha') && $request->filled('proximo_turno_hora')) {
            try {
                $paciente = Client::find($request->client_id);
                $profesionalId = $request->proximo_turno_user_id ?: Auth::id();
                $servicioId = $request->proximo_turno_servicio_id;
                
                // Fallback de servicio si no se seleccionó
                if (!$servicioId) {
                    $primerServicio = \App\Models\Servicio::where('empresa_id', Auth::user()->empresa_id)->first();
                    $servicioId = $primerServicio ? $primerServicio->id : null;
                }

                $horaInicio = Carbon::parse($request->proximo_turno_fecha . ' ' . $request->proximo_turno_hora);
                $horaFin = $horaInicio->copy()->addMinutes(30)->format('H:i:s');

                \App\Models\Turno::create([
                    'empresa_id' => Auth::user()->empresa_id,
                    'user_id' => $profesionalId,
                    'created_by_user_id' => Auth::id(),
                    'origen_creacion' => 'medico_consulta',
                    'client_id' => $request->client_id,
                    'servicio_id' => $servicioId,
                    'cliente_nombre_manual' => $paciente ? $paciente->name : 'Paciente',
                    'fecha' => $request->proximo_turno_fecha,
                    'hora_inicio' => $request->proximo_turno_hora,
                    'hora_fin' => $horaFin,
                    'estado' => 'pendiente',
                    'monto' => 0,
                    'notas' => 'Próximo turno agendado por médico en consulta de evolución HCE #' . $record->id . '. ' . ($request->proximo_turno_notas ?? ''),
                ]);
            } catch (\Exception $e) {
                \Log::warning('No se pudo agendar el próximo turno desde HCE: ' . $e->getMessage());
            }
        }

        if ($request->has('redirect_to_history')) {
            return redirect()->route('empresa.medical_records.patient_history', $request->client_id)
                ->with('success', 'Estudio o archivo adjunto subido correctamente.');
        }

        return redirect()->route('empresa.medical_records.index')
            ->with('success', 'Historia clínica y archivos adjuntos guardados correctamente.');
    }

    public function show(MedicalRecord $medical_record)
    {
        // Chequeo manual de seguridad para asegurar el aislamiento de datos (Multi-tenancy)
        if ($medical_record->empresa_id !== Auth::user()->empresa_id) {
            abort(403, 'Acción no autorizada.');
        }

        return view('empresa.medical_records.show', compact('medical_record'));
    }

    /**
     * Genera la Receta Médica Oficial Imprimible de una evolución clínica.
     * Excluye notas privadas internas y diferencia medicación crónica vs temporal.
     */
    public function printPrescription(MedicalRecord $medical_record)
    {
        // Aislamiento multiempresa obligatorio
        if ((int) $medical_record->empresa_id !== (int) Auth::user()->empresa_id) {
            abort(403, 'Acción no autorizada.');
        }

        $medical_record->load(['patient.obraSocial', 'doctor', 'empresa.config']);

        $specData = $medical_record->specialized_data;
        if (is_string($specData)) {
            $specData = json_decode($specData, true) ?? [];
        }
        $medications = (is_array($specData) && !empty($specData['medications']) && is_array($specData['medications']))
            ? $specData['medications']
            : [];

        // Código verificador HMAC criptográfico y URL pública para el código QR oficial de la receta
        $qrHash = substr(hash_hmac('sha256', 'receta|' . $medical_record->id . '|' . $medical_record->empresa_id, (string) config('app.key')), 0, 16);
        $qrVerifyUrl = route('receta.verify', ['medical_record' => $medical_record->id, 'hash' => $qrHash]);

        return view('empresa.medical_records.prescription_print', [
            'record'      => $medical_record,
            'empresa'     => $medical_record->empresa ?? Auth::user()->empresa,
            'patient'     => $medical_record->patient,
            'doctor'      => $medical_record->doctor,
            'medications' => $medications,
            'qrHash'      => strtoupper($qrHash),
            'qrVerifyUrl' => $qrVerifyUrl,
        ]);
    }

    /**
     * Verificación pública de autenticidad de Receta Médica Electrónica escaneada mediante Código QR.
     * Muestra datos oficiales de validación sin exponer notas internas privadas.
     */
    public function verifyPrescriptionQr(MedicalRecord $medical_record, string $hash)
    {
        $expectedHash = substr(hash_hmac('sha256', 'receta|' . $medical_record->id . '|' . $medical_record->empresa_id, (string) config('app.key')), 0, 16);
        $isValid = hash_equals(strtolower($expectedHash), strtolower($hash));

        $medical_record->load(['patient.obraSocial', 'doctor', 'empresa.config']);

        $specData = $medical_record->specialized_data;
        if (is_string($specData)) {
            $specData = json_decode($specData, true) ?? [];
        }
        $medications = (is_array($specData) && !empty($specData['medications']) && is_array($specData['medications']))
            ? $specData['medications']
            : [];

        return view('public.receta_verify', [
            'isValid'     => $isValid,
            'record'      => $medical_record,
            'empresa'     => $medical_record->empresa,
            'patient'     => $medical_record->patient,
            'doctor'      => $medical_record->doctor,
            'medications' => $medications,
            'codigoQr'    => strtoupper($expectedHash),
        ]);
    }

    public function edit(MedicalRecord $medical_record)
    {
        if ($medical_record->empresa_id !== Auth::user()->empresa_id) {
            abort(403, 'Acción no autorizada.');
        }

        $empresaId = Auth::user()->empresa_id;
        $patients = Client::where('empresa_id', $empresaId)->get();
        $selectedPatientId = $medical_record->client_id;

        return view('empresa.medical_records.edit', compact('medical_record', 'patients', 'selectedPatientId'));
    }

    public function update(Request $request, MedicalRecord $medical_record)
    {
        if ($medical_record->empresa_id !== Auth::user()->empresa_id) {
            abort(403, 'Acción no autorizada.');
        }

        $request->validate([
            'client_id'        => 'required|exists:clients,id',
            'specialty'       => 'nullable|string|max:255',
            'reason_for_visit' => 'nullable|string|max:500',
            'diagnosis'        => 'nullable|string',
            'treatment'        => 'nullable|string',
            'internal_notes'   => 'nullable|string',
        ]);

        $medical_record->update([
            'client_id'        => $request->client_id,
            'specialty'       => $request->specialty,
            'reason_for_visit' => $request->reason_for_visit,
            'diagnosis'        => $request->diagnosis,
            'treatment'        => $request->treatment,
            'internal_notes'   => $request->internal_notes,
            'specialized_data' => $request->has('specialized_data') ? json_decode($request->specialized_data, true) : null,
        ]);

        // Procesar Adjuntos Nuevos -> Bunny.net
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('medical_records/' . $medical_record->id, 'bunny_storage');
                \App\Models\MedicalRecordAttachment::create([
                    'medical_record_id' => $medical_record->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        if ($request->has('redirect_to_history')) {
            return redirect()->route('empresa.medical_records.patient_history', $request->client_id)
                ->with('success', 'Evolución y estudios actualizados correctamente.');
        }

        return redirect()->route('empresa.medical_records.index')
            ->with('success', 'Evolución médica actualizada correctamente.');
    }

    public function patientHistory(Client $client)
    {
        // Aislamiento estricto multiempresa
        if ((int) $client->empresa_id !== (int) Auth::user()->empresa_id) {
            abort(403, 'Acción no autorizada.');
        }

        $client->load(['obraSocial', 'affiliatePlan']);

        $records = MedicalRecord::where('client_id', $client->id)
            ->where('empresa_id', Auth::user()->empresa_id)
            ->with(['doctor', 'attachments'])
            ->latest()
            ->get();

        // Cargar estudios y documentación digitalizados por Recepción para mostrarlos directamente al médico
        $receptionStudies = \App\Models\ClientStudy::where('empresa_id', Auth::user()->empresa_id)
            ->where('client_id', $client->id)
            ->latest()
            ->get();

        // Extraer los últimos signos vitales registrados para mostrarlos en resumen ejecutivo superior
        $latestVitals = null;
        foreach ($records as $r) {
            $data = $r->specialized_data ?? [];
            if (is_string($data)) {
                $data = json_decode($data, true) ?? [];
            }
            $v = (is_array($data) && isset($data['vitals']) && is_array($data['vitals'])) ? $data['vitals'] : [];
            if (!empty($v['sys']) || !empty($v['dia']) || !empty($v['glucose']) || !empty($v['heart']) || !empty($v['weight']) || !empty($v['spo2']) || !empty($v['temp'])) {
                $latestVitals = [
                    'vitals' => $v,
                    'date' => $r->created_at ? $r->created_at->format('d/m/Y H:i') : '',
                    'doctor' => $r->doctor?->name ?? 'Profesional',
                    'specialty' => $r->specialty ?? 'Clínica General',
                ];
                break;
            }
        }

        // Consolidados especializados para Carátulas de Kinesiología, Traumatología y Cardiología
        $kineMapaConsolidado = [];
        $kineUltimo = null;
        $evaHistory = [];

        $traumaMapaConsolidado = [];
        $traumaUltimo = null;

        $cardioUltimo = null;

        // Recorrer de más antiguo a más reciente para acumular mapas anatómicos y serie EVA
        foreach ($records->reverse() as $r) {
            $data = $r->specialized_data ?? [];
            if (is_string($data)) {
                $data = json_decode($data, true) ?? [];
            }
            if (!is_array($data)) continue;

            $fechaStr = $r->created_at ? $r->created_at->format('d/m/Y') : '';
            $docStr = $r->doctor?->name ?? 'Profesional';

            // Kinesiología
            $k = (isset($data['kinesio']) && is_array($data['kinesio'])) ? $data['kinesio'] : [];
            if (!empty($k['mapa_corporal']) && is_array($k['mapa_corporal'])) {
                foreach ($k['mapa_corporal'] as $zKey => $zVal) {
                    $kineMapaConsolidado[$zKey] = $zVal;
                }
            }
            if (!empty($k['region']) || (isset($k['eva']) && $k['eva'] !== '') || !empty($k['rom']) || !empty($k['plan']) || !empty($k['mapa_corporal'])) {
                $kineUltimo = array_merge($k, ['date' => $fechaStr, 'doctor' => $docStr]);
                if (isset($k['eva']) && $k['eva'] !== '' && is_numeric($k['eva'])) {
                    $evaHistory[] = ['date' => $fechaStr, 'eva' => (int) $k['eva']];
                }
            }

            // Traumatología
            $t = (isset($data['traumatologia']) && is_array($data['traumatologia'])) ? $data['traumatologia'] : [];
            if (!empty($t['mapa_oseo']) && is_array($t['mapa_oseo'])) {
                foreach ($t['mapa_oseo'] as $zKey => $zVal) {
                    $traumaMapaConsolidado[$zKey] = $zVal;
                }
            }
            if (!empty($t['zona']) || !empty($t['mecanismo']) || !empty($t['imagenes']) || !empty($t['conducta']) || !empty($t['mapa_oseo'])) {
                $traumaUltimo = array_merge($t, ['date' => $fechaStr, 'doctor' => $docStr]);
            }

            // Cardiología
            $c = (isset($data['cardio']) && is_array($data['cardio'])) ? $data['cardio'] : [];
            if (!empty($c['riesgo_cardiovascular']) || !empty($c['nyha']) || !empty($c['ecg_ritmo']) || !empty($c['fevi']) || !empty($c['hallazgos']) || !empty($c['sintomas'])) {
                $cardioUltimo = array_merge($c, ['date' => $fechaStr, 'doctor' => $docStr]);
            }
        }

        return view('empresa.medical_records.patient_history', compact(
            'client',
            'records',
            'receptionStudies',
            'latestVitals',
            'kineMapaConsolidado',
            'kineUltimo',
            'evaHistory',
            'traumaMapaConsolidado',
            'traumaUltimo',
            'cardioUltimo'
        ));
    }

    public function attachFile(Request $request, MedicalRecord $medical_record)
    {
        if ($medical_record->empresa_id !== Auth::user()->empresa_id) {
            abort(403, 'Acción no autorizada.');
        }

        $request->validate([
            'attachments' => 'required|array',
            'attachments.*' => 'file|max:20480', // 20MB por archivo
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('medical_records/' . $medical_record->id, 'bunny_storage');
                \App\Models\MedicalRecordAttachment::create([
                    'medical_record_id' => $medical_record->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('empresa.medical_records.patient_history', $medical_record->client_id)
            ->with('success', 'Estudios o reportes cargados y asociados correctamente a la visita.');
    }

    /**
     * Endpoint unificado de guardado rápido directo desde la Historia Clínica para TODAS las especialidades:
     * Odontología (odontograma), Kinesiología (mapa_corporal), Traumatología (mapa_oseo),
     * Clínica Médica (vitals / Presión Arterial) y Cardiología (cardio + vitals).
     */
    public function saveSpecialtyMap(Request $request, Client $client)
    {
        if ((int) $client->empresa_id !== (int) Auth::user()->empresa_id) {
            abort(403, 'Acción no autorizada.');
        }

        $validated = $request->validate([
            'tipo' => 'required|in:odontograma,kinesio,traumatologia,vitals,cardiologia',
            'mapa' => 'nullable|array',
            'vitals' => 'nullable|array',
            'cardio' => 'nullable|array',
        ]);

        $tipo = $validated['tipo'];
        $mapa = $validated['mapa'] ?? [];
        $vitalsIn = $validated['vitals'] ?? [];
        $cardioIn = $validated['cardio'] ?? [];

        $mapaEspecialidades = [
            'odontograma'   => 'Odontología',
            'kinesio'       => 'Kinesiología y Rehabilitación',
            'traumatologia' => 'Traumatología y Ortopedia',
            'vitals'        => 'Clínica Médica General',
            'cardiologia'   => 'Cardiología',
        ];
        $especialidadTexto = $mapaEspecialidades[$tipo];

        // Reutilizar si ya existe un registro de hoy de esta especialidad para evitar duplicar evoluciones el mismo día
        $recordHoy = MedicalRecord::where('empresa_id', Auth::user()->empresa_id)
            ->where('client_id', $client->id)
            ->where('specialty', $especialidadTexto)
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->first();

        $specData = [];
        if ($recordHoy) {
            $raw = $recordHoy->specialized_data ?? [];
            $specData = is_string($raw) ? (json_decode($raw, true) ?? []) : (is_array($raw) ? $raw : []);
        }

        $diagResumen = '';
        if ($tipo === 'odontograma') {
            $specData['odontograma'] = $mapa;
            $piezas = array_keys($mapa);
            $diagResumen = 'Actualización de Odontograma FDI: ' . (count($piezas) ? 'Piezas ' . implode(', ', $piezas) : 'Boca sana / sin anomalías');
        } elseif ($tipo === 'kinesio') {
            $resumenZonas = collect($mapa)->map(fn($z) => ($z['label'] ?? 'Zona') . ' (' . ($z['estado'] ?? '') . ')')->implode(', ');
            $specData['kinesio'] = array_merge(is_array($specData['kinesio'] ?? null) ? $specData['kinesio'] : [], [
                'mapa_corporal' => $mapa,
            ]);
            if (empty($specData['kinesio']['region']) && $resumenZonas !== '') {
                $specData['kinesio']['region'] = mb_substr($resumenZonas, 0, 120);
            }
            $diagResumen = 'Actualización de mapa kinésico: ' . ($resumenZonas ?: 'Sin zonas activas');
        } elseif ($tipo === 'traumatologia') {
            $resumenZonas = collect($mapa)->map(fn($z) => ($z['label'] ?? 'Zona') . ' (' . ($z['estado'] ?? '') . ')')->implode(', ');
            $specData['traumatologia'] = array_merge(is_array($specData['traumatologia'] ?? null) ? $specData['traumatologia'] : [], [
                'mapa_oseo' => $mapa,
            ]);
            if (empty($specData['traumatologia']['zona']) && $resumenZonas !== '') {
                $specData['traumatologia']['zona'] = mb_substr($resumenZonas, 0, 120);
            }
            $diagResumen = 'Actualización de mapa traumatológico: ' . ($resumenZonas ?: 'Sin zonas activas');
        } elseif ($tipo === 'vitals') {
            $specData['vitals'] = array_merge(is_array($specData['vitals'] ?? null) ? $specData['vitals'] : [], $vitalsIn);
            $ta = (!empty($vitalsIn['sys']) || !empty($vitalsIn['dia'])) ? ('TA ' . ($vitalsIn['sys'] ?? '--') . '/' . ($vitalsIn['dia'] ?? '--') . ' mmHg') : '';
            $glu = !empty($vitalsIn['glucose']) ? ('Glucemia ' . $vitalsIn['glucose'] . ' mg/dL') : '';
            $fc = !empty($vitalsIn['heart']) ? ('FC ' . $vitalsIn['heart'] . ' lpm') : '';
            $partes = array_filter([$ta, $glu, $fc]);
            $diagResumen = 'Control de signos vitales: ' . (count($partes) ? implode(' · ', $partes) : 'Parámetros actualizados');
        } elseif ($tipo === 'cardiologia') {
            $specData['cardio'] = array_merge(is_array($specData['cardio'] ?? null) ? $specData['cardio'] : [], $cardioIn);
            if (!empty($vitalsIn)) {
                $specData['vitals'] = array_merge(is_array($specData['vitals'] ?? null) ? $specData['vitals'] : [], $vitalsIn);
            }
            $partes = array_filter([
                (!empty($vitalsIn['sys']) || !empty($vitalsIn['dia'])) ? ('TA ' . ($vitalsIn['sys'] ?? '--') . '/' . ($vitalsIn['dia'] ?? '--')) : '',
                !empty($cardioIn['fevi']) ? ('FEVI ' . $cardioIn['fevi'] . '%') : '',
                !empty($cardioIn['riesgo_cardiovascular']) ? ('Riesgo ' . $cardioIn['riesgo_cardiovascular']) : '',
                !empty($cardioIn['ecg_ritmo']) ? ('ECG ' . $cardioIn['ecg_ritmo']) : '',
            ]);
            $diagResumen = 'Control cardiológico: ' . (count($partes) ? implode(' · ', $partes) : 'Evaluación actualizada');
        }

        if ($recordHoy) {
            $recordHoy->specialized_data = $specData;
            if (empty($recordHoy->diagnosis) || str_starts_with($recordHoy->diagnosis, 'Actualización de') || str_starts_with($recordHoy->diagnosis, 'Control de') || str_starts_with($recordHoy->diagnosis, 'Control cardiológico')) {
                $recordHoy->diagnosis = $diagResumen;
            }
            $recordHoy->save();
        } else {
            MedicalRecord::create([
                'empresa_id' => Auth::user()->empresa_id,
                'client_id' => $client->id,
                'user_id' => Auth::id(),
                'specialty' => $especialidadTexto,
                'reason_for_visit' => 'Actualización rápida en Historia Clínica',
                'diagnosis' => $diagResumen,
                'specialized_data' => $specData,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cambios guardados correctamente en la Historia Clínica del paciente.',
        ]);
    }
}
