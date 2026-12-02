<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\Turno;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * Clase TurneroPortalController
 * Controla el Portal Público de TV/Smart TV de sala de espera para llamada de pacientes en tiempo real.
 */
class TurneroPortalController extends Controller
{
    /**
     * Normaliza cualquier tamaño en pulgadas (ej. 32, 42, 43, 50, 55, 65)
     * al perfil visual calibrado correspondiente ('32', '40', '50', '55').
     */
    private function normalizeTvSize($pulgadas): ?string
    {
        if ($pulgadas === null || $pulgadas === '') {
            return null;
        }
        $num = (int) $pulgadas;
        if ($num <= 0) {
            return null;
        }
        if ($num <= 36) {
            return '32';
        }
        if ($num <= 46) {
            return '40';
        }
        if ($num <= 52) {
            return '50';
        }
        return '55';
    }

    /**
     * Renderizar el portal turnero OLED para la Smart TV del hospital.
     */
    public function index($slug)
    {
        $empresa = Empresa::where('slug', $slug)->firstOrFail();
        return view('portales.turnero.tv', compact('empresa'));
    }

    /**
     * Acceso corto, libre y sin restricciones al Monitor de Sala de la clínica DEMO (/demo, /demo32, /demo42, /demo50, /demo55, etc.).
     */
    public function demo($pulgadas = null)
    {
        // Buscar la empresa de demostración clínica prioritaria
        $empresa = Empresa::where('slug', 'clinica-dental-prueba')->first()
            ?? Empresa::where('slug', 'clinica-demo')->first()
            ?? Empresa::where('slug', 'dental-premium')->first()
            ?? Empresa::firstOrFail();

        $tvSizeForced = $this->normalizeTvSize($pulgadas);
        $tvLabelCustom = $pulgadas ? ((int) $pulgadas . '"') : null;

        return view('portales.turnero.tv', compact('empresa', 'tvSizeForced', 'tvLabelCustom'));
    }

    /**
     * Acceso corto por código identificatorio único de cada clínica (/tv/{codigo} o /tv/{codigo}/{pulgadas}),
     * evitando mezclas entre instituciones y permitiendo códigos breves con o sin pulgadas al final (ej. /tv/cami32, /tv/cami42).
     */
    public function byCode($codigo, $pulgadas = null)
    {
        $codigoLimpio = strtolower(trim($codigo));
        $tvSizeForced = $this->normalizeTvSize($pulgadas);
        $tvLabelCustom = $pulgadas ? ((int) $pulgadas . '"') : null;

        // Atajo directo para la demostración (ej. /tv/demo, /tv/demo32, /tv/demo42)
        if ($codigoLimpio === 'demo') {
            return $this->demo($pulgadas);
        }
        if (preg_match('/^demo(\d{2})$/', $codigoLimpio, $m)) {
            return $this->demo($m[1]);
        }

        // Buscar empresa por código exacto primero
        $empresa = $this->findEmpresaByShortCode($codigoLimpio);

        // Si no coincide y termina en 2 dígitos de pulgadas (ej. cami32, cami42, cami50), separar código + pulgadas
        if (!$empresa && !$pulgadas && preg_match('/^([a-z0-9_-]+?)(\d{2})$/', $codigoLimpio, $m)) {
            $posibleCodigo = $m[1];
            $posiblesPulgadas = (int) $m[2];
            if ($posiblesPulgadas >= 24 && $posiblesPulgadas <= 85) {
                $empresa = $this->findEmpresaByShortCode($posibleCodigo);
                if ($empresa) {
                    $tvSizeForced = $this->normalizeTvSize($posiblesPulgadas);
                    $tvLabelCustom = $posiblesPulgadas . '"';
                }
            }
        }

        if (!$empresa) {
            abort(404, 'No se encontró una clínica asociada a ese código de monitor.');
        }

        return view('portales.turnero.tv', compact('empresa', 'tvSizeForced', 'tvLabelCustom'));
    }

    /**
     * Busca una empresa por slug exacto, tv_code configurado, ID numérico o prefijo inicial del slug.
     */
    private function findEmpresaByShortCode(string $codigoLimpio): ?Empresa
    {
        // 1. Coincidencia exacta por slug
        $empresa = Empresa::where('slug', $codigoLimpio)->first();
        if ($empresa) {
            return $empresa;
        }

        // 2. Coincidencia por código corto personalizado en config_pasarelas['tv_code']
        $empresas = Empresa::all();
        foreach ($empresas as $emp) {
            $tvCode = strtolower(trim($emp->config_pasarelas['tv_code'] ?? ''));
            if ($tvCode !== '' && $tvCode === $codigoLimpio) {
                return $emp;
            }
        }

        // 3. Coincidencia por ID numérico o prefijo inicial del slug (4+ caracteres)
        if (is_numeric($codigoLimpio)) {
            return Empresa::find((int) $codigoLimpio);
        }

        return Empresa::where('slug', 'like', $codigoLimpio . '%')->first();
    }

    /**
     * Endpoint API para que la Smart TV consulte el llamado activo actual (polling de 3 seg).
     */
    public function activeCall($slug)
    {
        $empresa = Empresa::where('slug', $slug)->firstOrFail();

        // Obtener los últimos 10 turnos llamados o en consulta
        $historicos = Turno::where('empresa_id', $empresa->id)
            ->whereIn('estado_cola', ['llamado', 'en_consulta'])
            ->with(['cliente', 'user'])
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();

        $mappedHistoricos = $historicos->map(function($t) {
            return [
                'id' => $t->id,
                'paciente' => $t->cliente?->name ?? $t->cliente_nombre_manual ?? 'Paciente',
                'doctor' => $t->user?->name ?? 'Médico',
                'consultorio' => $t->user?->consultorio ?? 'Consultorio',
                'hora' => Carbon::parse($t->updated_at)->format('H:i'),
                'estado_cola' => $t->estado_cola,
                'called_at' => $t->updated_at->timestamp
            ];
        });

        // Verificar si el primer turno (el más reciente) está en estado 'llamado' y es una llamada activa reciente (<= 120 seg)
        $firstTurno = $historicos->first();
        $isRecent = $firstTurno && $firstTurno->estado_cola === 'llamado' && abs($firstTurno->updated_at->timestamp - time()) <= 120;

        if ($isRecent) {
            return response()->json([
                'success' => true,
                'called' => true,
                'paciente' => $firstTurno->cliente?->name ?? $firstTurno->cliente_nombre_manual ?? 'Paciente',
                'doctor' => $firstTurno->user?->name ?? 'Médico Asignado',
                'consultorio' => $firstTurno->user?->consultorio ?? 'Box Consultorio',
                'called_at' => $firstTurno->updated_at->timestamp,
                'historicos' => $mappedHistoricos
            ]);
        }

        return response()->json([
            'success' => true,
            'called' => false,
            'historicos' => $mappedHistoricos
        ]);
    }
}
