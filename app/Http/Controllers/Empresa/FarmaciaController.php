<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador del Módulo Independiente de Farmacia Interna (Dispensario y Venta).
 *
 * Solo es accesible cuando el Owner habilita el interruptor mod_farmacia
 * en la configuración de la clínica. Centraliza recetas emitidas por los médicos,
 * control de stock de medicamentos, droguerías y caja/despacho propio de farmacia.
 */
class FarmaciaController extends Controller
{
    /**
     * Panel principal del sector Farmacia Interna.
     */
    public function index()
    {
        $user = Auth::user();
        $empresa = $user->empresa;

        // Resguardo estricto: si la clínica no tiene Farmacia encendida por el Owner, bloquear acceso
        if (!$empresa || !$empresa->config?->mod_farmacia) {
            abort(403, 'El módulo de Farmacia Interna no se encuentra habilitado para esta clínica.');
        }

        $empresaId = $empresa->id;

        // 1. Estadísticas de stock de medicamentos/insumos cargados en el catálogo de la clínica
        $totalMedicamentos = Product::where('empresa_id', $empresaId)
            ->where('active', true)
            ->count();

        $stockCritico = Product::where('empresa_id', $empresaId)
            ->where('active', true)
            ->whereNotNull('stock_min')
            ->whereColumn('stock', '<=', 'stock_min')
            ->orderBy('stock', 'asc')
            ->take(8)
            ->get();

        // 2. Recetas recientes emitidas en consultas médicas (solo registros que tienen medicamentos)
        $ultimasEvoluciones = MedicalRecord::where('empresa_id', $empresaId)
            ->with(['patient.obraSocial', 'doctor'])
            ->latest()
            ->take(40)
            ->get();

        $recetasRecientes = [];
        foreach ($ultimasEvoluciones as $rec) {
            $spec = $rec->specialized_data;
            if (is_string($spec)) {
                $spec = json_decode($spec, true) ?? [];
            }
            $meds = (is_array($spec) && !empty($spec['medications']) && is_array($spec['medications']))
                ? $spec['medications']
                : [];

            if (count($meds) > 0) {
                $recetasRecientes[] = [
                    'record' => $rec,
                    'medications' => $meds,
                ];
            }

            if (count($recetasRecientes) >= 15) {
                break;
            }
        }

        return view('empresa.farmacia.index', compact(
            'empresa',
            'totalMedicamentos',
            'stockCritico',
            'recetasRecientes'
        ));
    }
}
