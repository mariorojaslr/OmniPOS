<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Turno;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controlador del Dashboard de Usuarios de Empresa (Profesionales Médicos, Odontólogos, Recepción o Cajeros).
 *
 * Adapta los datos automáticamente al tipo de empresa y al perfil del usuario:
 * - En clínicas/consultorios: muestra la agenda del día del profesional, acceso al consultorio,
 *   odontograma o historia clínica, llamado al Smart TV y cobro de coseguros según permisos.
 * - En comercios tradicionales: preserva las métricas comerciales de ventas y caja.
 */
class UsuarioDashboardController extends Controller
{
    public function index()
    {
        // ================= USUARIO ACTUAL =================
        $user = Auth::user();

        // Seguridad: si no tiene empresa, bloquear acceso
        if (!$user || !$user->empresa_id) {
            abort(403);
        }

        $empresa = $user->empresa;
        $empresaId = $user->empresa_id;
        $config = $empresa?->config;
        $esSalud = (bool) ($config?->mod_hce || $config?->mod_turnos);

        // ================= MÉTRICAS COMERCIALES (PRESERVADAS PARA COMERCIOS Y COBRO DE COSEGUROS) =================
        $ventasHoy = DB::table('ventas')
            ->where('empresa_id', $empresaId)
            ->where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->sum('total_con_iva');

        $cantidadVentasHoy = DB::table('ventas')
            ->where('empresa_id', $empresaId)
            ->where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->count();

        $ventasMes = DB::table('ventas')
            ->where('empresa_id', $empresaId)
            ->where('user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_con_iva');

        $cantidadVentasMes = DB::table('ventas')
            ->where('empresa_id', $empresaId)
            ->where('user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // ================= MÉTRICAS CLÍNICAS Y AGENDA DEL DÍA (SOLO SI ES CLÍNICA) =================
        $turnosHoy = collect();
        $evolucionesHoy = 0;
        $evolucionesMes = 0;
        $ultimosPacientes = collect();
        $espEfectiva = $user->especialidad_clinica_efectiva ?? 'clinica_general';
        $esRecepcion = ($user->sub_role === 'empleado' && !session()->has('owner_vista_clinica'))
            || ($espEfectiva === 'recepcion');

        if ($esSalud) {
            $queryTurnos = Turno::where('empresa_id', $empresaId)
                ->whereDate('fecha', today())
                ->with(['cliente', 'servicio', 'obraSocial', 'user'])
                ->orderBy('hora_inicio', 'asc');

            // Si es médico/odontólogo/especialista, ver sus propios turnos de hoy; si es recepción, ver toda la clínica
            if (!$esRecepcion) {
                $queryTurnos->where('user_id', $user->id);
            }

            $turnosHoy = $queryTurnos->get();

            $evolucionesHoy = MedicalRecord::where('empresa_id', $empresaId)
                ->where('user_id', $user->id)
                ->whereDate('created_at', today())
                ->count();

            $evolucionesMes = MedicalRecord::where('empresa_id', $empresaId)
                ->where('user_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            // Últimos pacientes con historia clínica para revisión rápida fuera de turno (ej. revisión nocturna)
            $ultimosPacientes = \App\Models\Client::where('empresa_id', $empresaId)
                ->withCount('medicalRecords')
                ->with(['obraSocial', 'latestMedicalRecord'])
                ->orderByDesc('updated_at')
                ->limit(6)
                ->get();
        }

        // ================= RETORNAR VISTA =================
        return view('empresa.usuario.dashboard', [
            'empresa' => $empresa,
            'config' => $config,
            'esSalud' => $esSalud,
            'esRecepcion' => $esRecepcion,
            'turnosHoy' => $turnosHoy,
            'evolucionesHoy' => $evolucionesHoy,
            'evolucionesMes' => $evolucionesMes,
            'ultimosPacientes' => $ultimosPacientes,
            'ventasHoy' => (float) $ventasHoy,
            'ventasMes' => (float) $ventasMes,
            'cantidadVentasHoy' => $cantidadVentasHoy,
            'cantidadVentasMes' => $cantidadVentasMes,
            'cantidadHoy' => $cantidadVentasHoy,
            'cantidadMes' => $cantidadVentasMes,
        ]);
    }
}
