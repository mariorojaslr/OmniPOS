<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\HelpArticle;
use App\Models\SystemUpdate;

/**
 * Migración aditiva que actualiza:
 * 1) El Manual Interactivo Contextual (help_articles) con guías específicas para cada
 *    sector nuevo o mejorado (Farmacia, Estación Profesional, Obras Sociales, Smart TV,
 *    Consulta Filtrada por Especialidad, Planes Acotados y Edición de Clínica Owner).
 * 2) La sección pública de Novedades y Actualizaciones (system_updates) con todas las
 *    mejoras entregadas en diciembre de 2026.
 */
return new class extends Migration
{
    /**
     * Registra los artículos del manual contextual y las novedades visibles para los clientes.
     */
    public function up(): void
    {
        // =========================================================================
        // 1. MANUAL INTERACTIVO CONTEXTUAL POR PANTALLA (help_articles)
        // =========================================================================
        $articulosManual = [
            [
                'route_name' => 'empresa.farmacia.index',
                'title' => '💊 Sector Independiente de Farmacia Interna & Dispensario',
                'content' => '<p>Este módulo independiente solo es visible cuando el administrador de la plataforma habilita <strong>Farmacia Interna</strong> para tu clínica.</p>
                <ul>
                    <li><strong>Recetas Médicas Listas para Despacho:</strong> Apenas un médico u odontólogo indica medicación en una consulta, la receta aparece automáticamente en esta bandeja con el detalle del paciente, obra social y fármacos diferenciados (Crónico vs Temporal).</li>
                    <li><strong>Imprimir Receta Oficial:</strong> Tocá el botón <em>Receta</em> para abrir el formato imprimible con el logo de la clínica, datos del paciente y firma del profesional.</li>
                    <li><strong>Despacho / Cobro en Caja:</strong> Usá <em>Caja / Despacho Farmacia (POS)</em> o <em>Entrega / Factura Manual</em> para vender medicamentos o registrar entregas bonificadas/gratuitas a afiliados descontando el stock automáticamente.</li>
                    <li><strong>Alertas de Reposición:</strong> El panel derecho te avisa en tiempo real qué medicamentos llegaron a su stock mínimo para reponer con tus droguerías.</li>
                </ul>',
                'video_url' => null,
            ],
            [
                'route_name' => 'empresa.usuario.dashboard',
                'title' => '🩺 Estación Profesional (Odontólogos, Clínicos y Recepción)',
                'content' => '<p>Tu pantalla de inicio se adapta automáticamente a tu rol y especialidad asignada:</p>
                <ul>
                    <li><strong>Si sos Odontólogo/a:</strong> Ves tus pacientes agendados de hoy, el botón <em>📢 Llamar TV</em> para anunciarlos en sala con tu consultorio y <em>🦷 Atender</em> para abrir directo tu Odontograma Interactivo FDI y Recetas.</li>
                    <li><strong>Si sos Médico Clínico o Especialista:</strong> Ves tu agenda del día, llamado al televisor y acceso directo a la evolución clínica filtrada a tu especialidad.</li>
                    <li><strong>Si sos Personal de Recepción:</strong> Ves todos los turnos de la clínica del día, acceso rápido al Hub de Recepción, alta de pacientes, cobro de coseguros y Monitor Smart TV.</li>
                </ul>',
                'video_url' => null,
            ],
            [
                'route_name' => 'empresa.medical_records.create',
                'title' => '📋 Consulta por Especialidad, Recetas Crónicas/Temporales e Interdisciplina',
                'content' => '<p>Entorno clínico inteligente diseñado para trabajar sin distracciones:</p>
                <ol>
                    <li><strong>Pantalla adaptada a tu especialidad:</strong> Cada profesional ve solo sus herramientas (el Clínico ve Signos Vitales, Recetas y Laboratorio; el Odontólogo ve Odontograma FDI y Recetas; el Cardiólogo sus escalas NYHA/ECG/FEVI; el Kinesiólogo su escala EVA y ROM).</li>
                    <li><strong>Consulta Interdisciplinaria Bajo Demanda:</strong> Si el paciente se atendió previamente con otra especialidad, aparecerán botones discretos arriba (ej. <em>🦷 Actividad Odontología</em> o <em>🩺 Actividad Clínica Médica</em>) para leer en solo lectura sin alterar datos ajenos.</li>
                    <li><strong>Receta Diferenciada (Permanente vs Temporal):</strong> Indicá si cada fármaco es <em>Permanente / Crónico</em> o un <em>Tratamiento Temporal</em> con su duración en días. El sistema calcula automáticamente cuándo finaliza.</li>
                    <li><strong>Próximo Turno desde la Consulta:</strong> Podés activar la tarjeta lateral <em>Próxima Visita / Turno</em> para dejar agendado el control del paciente quedando registrada tu autoría médica.</li>
                    <li><strong>Interconsulta Privada con IA:</strong> Usá el asistente confidencial para consultar interacciones o diagnósticos diferenciales.</li>
                </ol>',
                'video_url' => null,
            ],
            [
                'route_name' => 'empresa.medical_records.patient_history',
                'title' => '📖 Historia Clínica Única, Perfil Farmacológico y Receta Imprimible',
                'content' => '<p>Expediente cronológico unificado del paciente en la institución:</p>
                <ul>
                    <li><strong>Perfil Farmacológico Consolidado:</strong> Separa claramente la <em>Medicación Crónica / Permanente</em> de los <em>Tratamientos Temporales</em> (indicando si están En Curso o Finalizados y qué médico recetó cada uno).</li>
                    <li><strong>Imprimir Receta Oficial:</strong> En cada consulta con medicación podés pulsar <em>Imprimir Receta</em> para generar la orden oficial con logo, obra social y firma, ocultando siempre las notas internas privadas.</li>
                    <li><strong>Estudios Adjuntos:</strong> Todos los PDFs, radiografías e imágenes se almacenan en el servidor especial de datos pesados para consulta instantánea.</li>
                </ul>',
                'video_url' => null,
            ],
            [
                'route_name' => 'empresa.obras_sociales.index',
                'title' => '🏥 Gestión de Obras Sociales, Prepagas y Convenios',
                'content' => '<p>Administrá todas las obras sociales y prepagas con las que opera tu clínica:</p>
                <ul>
                    <li><strong>Alta de Convenio:</strong> Cargá nombre, CUIT, código de prestador, datos de contacto y dejá encendido <em>Convenio Activo</em> para que aparezca al agendar turnos y en la ficha del paciente.</li>
                    <li><strong>Importación Masiva:</strong> Podés subir un Excel con tu padrón de obras sociales o exportar el listado vigente.</li>
                </ul>',
                'video_url' => null,
            ],
            [
                'route_name' => 'empresa.turnos.create',
                'title' => '📅 Agendamiento de Turnos y Asignación de Profesional',
                'content' => '<p>Pasos para reservar un turno de forma ágil:</p>
                <ol>
                    <li>Seleccioná el <strong>Servicio / Especialidad</strong> y el <strong>Profesional</strong> (si necesitás dar de alta un nuevo médico u obra social, tenés los accesos directos arriba de cada campo).</li>
                    <li>Buscá al <strong>Paciente</strong> o crealo en el acto con el botón verde <strong>+</strong>.</li>
                    <li>Elegí la <strong>Obra Social</strong> (o Particular), fecha y hora de inicio, y confirmá la reserva. Quedará identificado si el turno fue generado por recepción o por el médico.</li>
                </ol>',
                'video_url' => null,
            ],
            [
                'route_name' => 'empresa.turnos.online-config',
                'title' => '📺 Configuración de Smart TV por Pulgadas (32", 40", 50", 55"+) y Portal Web',
                'content' => '<p>Personalizá los televisores de tu sala de espera y el portal de reservas:</p>
                <ul>
                    <li><strong>Tamaño del Televisor:</strong> Elegí 32", 40"/43", 50" o 55"+ para que las letras, tarjetas de llamado y zócalo se vean prolijos y sin recortes.</li>
                    <li><strong>Código Corto de TV:</strong> Definí un código breve (4 a 6 caracteres) para abrir el monitor sin contraseñas en <code>/tv/CODIGO32</code> o <code>/tv/CODIGO40</code>.</li>
                    <li><strong>Fader Automático de Audio:</strong> Al llamar a un paciente, el monitor baja suavemente la música ambiental de YouTube, anuncia el llamado por voz y vuelve a subir el volumen solo.</li>
                </ul>',
                'video_url' => null,
            ],
            [
                'route_name' => 'owner.planes.index',
                'title' => '👑 Gestión de Planes Médicos Acotados (Panel Owner)',
                'content' => '<p>Definí los planes comerciales con límites claros y medibles (sin recursos ilimitados):</p>
                <ul>
                    <li>Configurá <strong>Precio Mensual</strong>, <strong>Instalación Pago Único</strong>, tope de <strong>Usuarios</strong>, <strong>Pacientes</strong>, <strong>Consultorios</strong>, cantidad de <strong>Smart TVs autorizados</strong>, <strong>GB en Servidor Especial de Datos Pesados</strong> y <strong>Cupo mensual de IA</strong>.</li>
                </ul>',
                'video_url' => null,
            ],
            [
                'route_name' => 'owner.empresas.edit',
                'title' => '🏢 Identidad Exclusiva, Logo, URL Marca Blanca y Módulos Switchables',
                'content' => '<p>Control total de cada clínica desde el Panel Owner:</p>
                <ul>
                    <li><strong>Aislamiento y Marca Blanca:</strong> Subí el logo oficial, elegí los colores, definí el <em>slug</em> único y el código corto del Smart TV. Cada clínica recibe su propia URL privada de ingreso (<code>/clinica/slug</code>) donde solo pueden acceder sus propios usuarios.</li>
                    <li><strong>Módulos Switchables:</strong> Encendé o apagá <em>Odontograma</em>, <em>Internación</em>, <em>Historia Clínica</em>, <em>Turnos</em> y <em>Farmacia Interna</em> según lo contratado por cada institución.</li>
                </ul>',
                'video_url' => null,
            ],
        ];

        foreach ($articulosManual as $art) {
            HelpArticle::updateOrCreate(
                ['route_name' => $art['route_name']],
                [
                    'title'     => $art['title'],
                    'content'   => $art['content'],
                    'video_url' => $art['video_url'],
                    'is_active' => true,
                ]
            );
        }

        // =========================================================================
        // 2. NOVEDADES Y ACTUALIZACIONES VISIBLES PARA CLIENTES (system_updates)
        // =========================================================================
        $novedades = [
            [
                'title'        => '💊 Nuevo Módulo Independiente de Farmacia Interna (Activable por Clínica)',
                'description'  => 'Incorporamos un sector exclusivo de Farmacia Interna y Dispensario con bandeja sincronizada de recetas emitidas en consultorios, control de stock de medicamentos, alertas de reposición y caja independiente para ventas o entregas a afiliados. Se activa solo en las instituciones que lo requieran.',
                'image'        => '/images/logo_omnipos.png',
                'type'         => 'Farmacia & Stock',
                'publish_date' => '2026-12-02',
                'link_tutorial'=> null,
            ],
            [
                'title'        => '🖨️ Recetas Médicas Oficiales Imprimibles y Perfil Crónico vs Temporal',
                'description'  => 'Ahora cada consulta con prescripción permite emitir la Receta Médica Oficial lista para imprimir o guardar en PDF con el logo de la clínica, obra social del paciente y firma del profesional. Además, la Historia Clínica diferencia automáticamente la medicación crónica permanente de los tratamientos temporales con fecha de finalización.',
                'image'        => '/images/logo_omnipos.png',
                'type'         => 'Historia Clínica',
                'publish_date' => '2026-12-02',
                'link_tutorial'=> null,
            ],
            [
                'title'        => '🦷 Estación Personalizada por Especialidad e Interdisciplina Bajo Demanda',
                'description'  => 'Cada profesional (Odontólogo, Médico Clínico, Cardiólogo o Kinesiólogo) ingresa directamente a su consultorio adaptado a su especialidad, con sus turnos del día y botón de llamado al Smart TV. Los antecedentes de otras especialidades aparecen únicamente como botones discretos de consulta en solo lectura cuando el paciente tiene historial previo.',
                'image'        => '/images/logo_omnipos.png',
                'type'         => 'Clínica & Salud',
                'publish_date' => '2026-12-02',
                'link_tutorial'=> null,
            ],
            [
                'title'        => '📺 Monitor Smart TV Calibrado por Pulgadas (32", 40", 50", 55"+) con Fader de Audio',
                'description'  => 'El televisor de sala de espera ahora se calibra exactamente según las pulgadas de cada pantalla, cuenta con URL corta sin contraseñas y fader automático de audio que baja suavemente la música ambiental al llamar un paciente y vuelve a subirla al finalizar.',
                'image'        => '/images/logo_omnipos.png',
                'type'         => 'Recepción & Espera',
                'publish_date' => '2026-12-01',
                'link_tutorial'=> null,
            ],
            [
                'title'        => '🔐 Portal Exclusivo Marca Blanca por Clínica y Cobro Rápido de Coseguros',
                'description'  => 'Cada clínica dispone ahora de su puerta de ingreso exclusiva con su logo y colores propios, garantizando aislamiento total de usuarios. Además, el cobro de coseguros desde el turno precarga automáticamente al paciente y la práctica en caja.',
                'image'        => '/images/logo_omnipos.png',
                'type'         => 'Seguridad & Gestión',
                'publish_date' => '2026-12-02',
                'link_tutorial'=> null,
            ],
        ];

        foreach ($novedades as $nov) {
            SystemUpdate::updateOrCreate(
                ['title' => $nov['title']],
                $nov
            );
        }
    }

    /**
     * Reversión vacía para no borrar historial de documentación ni novedades.
     */
    public function down(): void
    {
    }
};
