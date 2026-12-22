<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\HelpArticle;
use App\Models\SystemUpdate;

return new class extends Migration
{
    /**
     * Registra en el Manual Interactivo Flotante y en el Changelog público (Novedades v2.8)
     * las nuevas Carátulas Visuales Interactivas por Especialidad:
     * Kinesiología (Body Chart SVG + EVA + Daniels), Traumatología (Mapa Osteoarticular SVG)
     * y Cardiología (Gauge FEVI + Monitor ECG + Riesgo CV + NYHA).
     */
    public function up(): void
    {
        HelpArticle::updateOrCreate(
            ['route_name' => 'empresa.medical_records.patient_history'],
            [
                'title' => 'Carátulas Visuales por Especialidad y Switch de Vista Owner',
                'content' => "<h5>Cada especialidad ve su propia carátula interactiva</h5>
                    <ul>
                        <li><strong>🩺 Médico Clínico:</strong> Resumen superior de Presión Arterial, Glucemia, FC, SpO₂, Temp, Peso y Curva de Evolución Clínica.</li>
                        <li><strong>🦷 Odontólogo:</strong> Odontograma Integral Acumulado FDI (5 caras por pieza) y evoluciones odontológicas.</li>
                        <li><strong>🏃 Kinesiólogo:</strong> Mapa Corporal Anatómico SVG (Frente y Dorso), Escala de Dolor EVA, Progreso de Sesiones, Fuerza Muscular (Daniels), Agentes Físicos y Curva de Dolor EVA.</li>
                        <li><strong>🦴 Traumatólogo:</strong> Mapa Osteoarticular / Esquelético SVG (Fracturas, Esguinces, Luxaciones, Prótesis/Cirugías, Altas), Lateralidad, Inmovilización e Imágenes Rx/RMN/TAC.</li>
                        <li><strong>🫀 Cardiólogo:</strong> Carátula Cardiovascular con Gauge SVG de FEVI (%), Monitor de Ritmo ECG/QTc, Riesgo CV, Clase NYHA, Síntomas Cardinales y Curva de Presión Arterial.</li>
                    </ul>",
                'is_active' => true,
            ]
        );

        SystemUpdate::updateOrCreate(
            ['title' => 'v2.8 — Carátulas Visuales Interactivas para Kinesiología, Traumatología y Cardiología'],
            [
                'description' => 'Se incorporaron herramientas visuales interactivas dedicadas para cada especialidad médica equivalentes al Odontograma: Mapa Corporal Kinésico SVG (Frente y Dorso) con curva de evolución del dolor EVA, sesiones y escala Daniels; Mapa Osteoarticular SVG para Traumatología y Ortopedia con inmovilización e imágenes; y Carátula Cardiológica Integral con indicador visual SVG de FEVI (%), monitor de ritmo ECG, Riesgo Cardiovascular, clase funcional NYHA y síntomas cardinales.',
                'type' => 'feature',
                'publish_date' => now()->toDateString(),
            ]
        );
    }

    public function down(): void
    {
        // Migración estrictamente aditiva
    }
};
