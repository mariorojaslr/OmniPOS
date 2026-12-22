<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/* |-------------------------------------------------------------------------- | CONTROLLERS |-------------------------------------------------------------------------- */

// ================= OWNER =================
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\EmpresaController;
use App\Http\Controllers\Owner\EmpresaUserController;
use App\Http\Controllers\Owner\PlanController;
use App\Http\Controllers\Owner\SuscripcionPagoController;
use App\Http\Controllers\Owner\SupportTicketController as OwnerSupportTicketController;
use App\Http\Controllers\Owner\SystemUpdateController;
use App\Http\Controllers\Owner\ResellerController;

// ================= EMPRESA =================
use App\Http\Controllers\Empresa\DashboardController as EmpresaDashboardController;
use App\Http\Controllers\Empresa\SupportTicketController;
use App\Http\Controllers\Empresa\ProductController;
use App\Http\Controllers\Empresa\ProductImageController;
use App\Http\Controllers\Empresa\ProductVideoController;
use App\Http\Controllers\Empresa\POSController;
use App\Http\Controllers\Empresa\VentaController;
use App\Http\Controllers\Empresa\UsuarioDashboardController;
use App\Http\Controllers\Empresa\UsuarioController;
use App\Http\Controllers\Empresa\ReporteController;
use App\Http\Controllers\Empresa\StockController;
use App\Http\Controllers\Empresa\ReplenishmentController;
use App\Http\Controllers\Empresa\RecipeController;
use App\Http\Controllers\Empresa\OrderController;
use App\Http\Controllers\Empresa\ProductionOrderController;
use App\Http\Controllers\Empresa\RubroController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Empresa\ConfiguracionEmpresaController;
use App\Http\Controllers\Empresa\ClientController;
use App\Http\Controllers\Empresa\SupplierController;
use App\Http\Controllers\Empresa\PurchaseController;
use App\Http\Controllers\Empresa\LabelController;
use App\Http\Controllers\Empresa\InventoryController;
use App\Http\Controllers\Empresa\BulkPriceUpdateController;
use App\Http\Controllers\Empresa\ExpenseController;
use App\Http\Controllers\Empresa\ExpenseCategoryController;
use App\Http\Controllers\Empresa\ListadoController;

// ================= AUTH =================
use App\Http\Controllers\Auth\PasswordController;

// ================= CATÃLOGO =================
use App\Http\Controllers\CatalogController;

/* |-------------------------------------------------------------------------- | RUTA RAÃZ Y CATÃLOGO (PÃšBLICO) |-------------------------------------------------------------------------- */
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/c/{empresa}', [CatalogController::class , 'index'])->name('catalog.index');
Route::get('/c/{empresa}/producto/{product}', [CatalogController::class , 'show'])->name('catalog.show');

// MODO DEMO (PUESTA EN MARCHA RÃPIDA - REEMPLAZADO POR DEMO EXPERIENCE)
// Route::get('/demo-mode', [DemoController::class, 'enter'])->name('demo.mode');

/* |-------------------------------------------------------------------------- | AUTH (BREEZE) |-------------------------------------------------------------------------- */
require __DIR__ . '/auth.php';

/* |-------------------------------------------------------------------------- | DASHBOARD Y RUTAS GLOBALES |-------------------------------------------------------------------------- */
Route::middleware('auth')->group(function() {
    
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role === 'owner') { return redirect()->route('owner.dashboard'); }
        if ($user->role === 'revendedor') { return redirect()->route('revendedor.dashboard'); }
        if ($user->role === 'usuario') { return redirect()->route('empresa.usuario.dashboard'); }
        return redirect()->route('empresa.dashboard');
    })->name('dashboard');

    // SALIDA DE MIMETIZACIÃ“N (ÃšNICA Y GLOBAL)
    Route::get('/return-to-owner', function(Request $request){
        if(session()->has('impersonator_id')){
            $ownerId = session()->pull('impersonator_id');
            $owner = \App\Models\User::find($ownerId);
            
            if($owner) {
                Auth::login($owner);
                
                // Limpieza profunda para evitar Error 419
                $request->session()->forget('impersonator_id');
                $request->session()->regenerate();
                $request->session()->regenerateToken();

                return redirect()->route('owner.dashboard')->with('success', 'Has vuelto a tu sesión de Propietario');
            }
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    })->name('owner.return-to-owner');

    // AYUDA CONTEXTUAL (MANUAL INTERACTIVO)
    Route::get('/help/fetch', [App\Http\Controllers\HelpArticleController::class, 'fetch'])->name('help.fetch');
    Route::post('/help/save', [App\Http\Controllers\HelpArticleController::class, 'save'])->name('help.save');
});

/* |-------------------------------------------------------------------------- | OWNER (ADMINISTRACIÃ“N MASTER) |-------------------------------------------------------------------------- */
Route::middleware(['auth', 'owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        Route::get('/dashboard', [OwnerDashboardController::class , 'index'])->name('dashboard')->middleware('can:isOwner');
        
        // MIMETIZACIÃ“N (Ruta Ãšnica Anti-Conflicto)
        Route::get('/mimetizar/empresa/{empresaId}/usuario/{usuario}', [App\Http\Controllers\Owner\EmpresaUserController::class, 'impersonate'])->name('empresas.users.impersonate');

        // GESTIÃ“N DE USUARIOS DE EMPRESA (Restaurado Full - Usa {empresaId} para evitar slug binding)
        Route::get('empresas/{empresaId}/users', [EmpresaUserController::class , 'index'])->name('empresas.users.index');
        Route::get('empresas/{empresaId}/users/create', [EmpresaUserController::class , 'create'])->name('empresas.users.create');
        Route::post('empresas/{empresaId}/users', [EmpresaUserController::class , 'store'])->name('empresas.users.store');
        Route::patch('empresas/{empresaId}/users/{usuario}/toggle', [EmpresaUserController::class , 'toggle'])->name('empresas.users.toggle');
        Route::patch('empresas/{empresaId}/users/{usuario}/reset-password', [EmpresaUserController::class , 'resetPassword'])->name('empresas.users.reset');

        Route::resource('empresas', EmpresaController::class)->except(['show'])->parameters(['empresas' => 'empresaId']);
        Route::resource('planes', PlanController::class)->except(['show'])->parameters(['planes' => 'plan']);
        Route::resource('resellers', ResellerController::class);
        Route::get('resellers/{reseller}/impersonate', [ResellerController::class, 'impersonate'])->name('resellers.impersonate');
        Route::resource('updates', SystemUpdateController::class);

        Route::get('suscripciones', [SuscripcionPagoController::class , 'index'])->name('facturacion.index');
        Route::get('suscripciones/create', [SuscripcionPagoController::class , 'create'])->name('facturacion.create');
        Route::post('suscripciones-upload', [SuscripcionPagoController::class, 'store'])->name('facturacion.store');

        // Centro de Comunicaciones
        Route::get('notificaciones', [App\Http\Controllers\Owner\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('notificaciones/send', [App\Http\Controllers\Owner\NotificationController::class, 'store'])->name('notifications.send');
        Route::put('notificaciones/{id}', [App\Http\Controllers\Owner\NotificationController::class, 'update'])->name('notifications.update');
        Route::delete('notificaciones/{id}', [App\Http\Controllers\Owner\NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::patch('notificaciones/{id}/toggle', [App\Http\Controllers\Owner\NotificationController::class, 'toggleActive'])->name('notifications.toggle');
        Route::post('notificaciones/{id}/read', [App\Http\Controllers\Owner\NotificationReadController::class, 'markAsRead'])->name('notifications.read');

        Route::resource('soporte', OwnerSupportTicketController::class)->names('soporte');
        Route::post('soporte/upload-media', [OwnerSupportTicketController::class, 'uploadMedia'])->name('soporte.uploadMedia');

        Route::patch('/empresas/{id}/toggle', [App\Http\Controllers\Owner\EmpresaController::class, 'toggleStatus'])->name('empresas.toggle');
        Route::patch('/empresas/{id}/renovar', [App\Http\Controllers\Owner\EmpresaController::class, 'renovar'])->name('empresas.renovar');
        
        // RUTA DE EMERGENCIA PARA SANAR COLUMNAS FALTANTES
        Route::get('/heal-database', [App\Http\Controllers\Owner\EmpresaController::class, 'healDatabase'])->name('heal.database');

        // CRM DE PROSPECTOS (NUEVO)
        Route::get('crm', [App\Http\Controllers\Owner\CRMController::class, 'index'])->name('crm.index');
        Route::post('crm/agent-report', [App\Http\Controllers\Owner\CRMController::class, 'agentReport'])->name('crm.agent-report');
        Route::post('crm/{user}/activate', [App\Http\Controllers\Owner\CRMController::class, 'activate'])->name('crm.activate');
        Route::patch('crm/{user}/notes', [App\Http\Controllers\Owner\CRMController::class, 'updateNotes'])->name('crm.notes');
        Route::post('crm/move', [App\Http\Controllers\Owner\CRMController::class, 'move'])->name('crm.move');
        Route::post('crm/archive', [App\Http\Controllers\Owner\CRMController::class, 'archive'])->name('crm.archive');
        Route::post('crm/delete', [App\Http\Controllers\Owner\CRMController::class, 'delete'])->name('crm.delete');
        Route::post('crm/scan-channel', [App\Http\Controllers\Owner\CRMController::class, 'scanChannel'])->name('crm.scan-channel');
        Route::post('crm/scan-all', [App\Http\Controllers\Owner\CRMController::class, 'scanAll'])->name('crm.scan-all');
        Route::post('crm/promote', [App\Http\Controllers\Owner\CRMController::class, 'promote'])->name('crm.promote');
        Route::post('settings', [OwnerDashboardController::class, 'updateSettings'])->name('settings.update');

    });

/* |-------------------------------------------------------------------------- | REVENDEDOR (GESTIÓN DE CARTERA) |-------------------------------------------------------------------------- */
Route::middleware(['auth', 'can:isRevendedor'])
    ->prefix('revendedor')
    ->name('revendedor.')
    ->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Revendedor\DashboardController::class, 'index'])->name('dashboard');
        
        // GESTIÓN DE EMPRESAS POR REVENDEDOR
        Route::resource('empresas', App\Http\Controllers\Revendedor\EmpresaController::class);
        Route::get('/empresas/{empresa}/impersonate', [App\Http\Controllers\Revendedor\DashboardController::class, 'impersonate'])->name('empresas.impersonate');
        Route::get('/empresas/{empresa}/config', [App\Http\Controllers\Revendedor\DashboardController::class, 'editConfig'])->name('empresas.config');
        Route::post('/empresas/{empresa}/config', [App\Http\Controllers\Revendedor\DashboardController::class, 'updateConfig'])->name('empresas.update_config');
        Route::get('/empresas/{empresa}/stats', [App\Http\Controllers\Revendedor\DashboardController::class, 'stats'])->name('empresas.stats');
        
        // SOPORTE E INCIDENCIAS
        Route::get('/soporte', [App\Http\Controllers\Revendedor\DashboardController::class, 'soporte'])->name('soporte.index');

        // MARCA BLANCA
        Route::get('/marca-blanca', [App\Http\Controllers\Revendedor\WhiteLabelController::class, 'edit'])->name('white_label.edit');
        Route::put('/marca-blanca', [App\Http\Controllers\Revendedor\WhiteLabelController::class, 'update'])->name('white_label.update');
    });


/* |-------------------------------------------------------------------------- | MODO DEMOSTRACIÓN (ACCESO DIRECTO A CLÍNICA) |-------------------------------------------------------------------------- */
Route::get('/demo-login', function() {
    $dentalUser = \App\Models\User::where('email', 'dental@poolhub.com')->first();

    if ($dentalUser) {
        \Auth::login($dentalUser);
        request()->session()->regenerate();
        return redirect()->route('empresa.dashboard')->with('success', 'Sesión iniciada en la Demostración de Clínica.');
    }

    return redirect()->route('login');
})->name('demo.direct-login');

Route::get('/demo-experience', function() {
    return redirect()->route('demo.direct-login');
})->name('demo.mode');


/* |-------------------------------------------------------------------------- | ONBOARDING COMERCIAL (PRE-ACTIVACIÃ“N) |-------------------------------------------------------------------------- */
Route::middleware(['auth'])->group(function () {
    Route::get('/registro-paso-2', [App\Http\Controllers\Auth\RegisteredUserController::class, 'paymentPage'])->name('register.pay');
    Route::post('/registro-voucher', [App\Http\Controllers\Auth\RegisteredUserController::class, 'processPayment'])->name('register.payment.store');
    
    Route::get('/registro-empresa', [App\Http\Controllers\Auth\RegisteredUserController::class, 'companyPage'])->name('register.company');
    Route::post('/registro-empresa', [App\Http\Controllers\Auth\RegisteredUserController::class, 'storeCompany'])->name('register.company.store');
});


/* |-------------------------------------------------------------------------- | SALIR DEL MODO "ENTRAR COMO USUARIO" (IMPERSONATE) |-------------------------------------------------------------------------- */
Route::middleware('auth')->get('/impersonate/leave', function (Request $request) {
    return redirect()->route('owner.return-to-owner');
})->name('impersonate.leave');


/* |-------------------------------------------------------------------------- | EMPRESA |-------------------------------------------------------------------------- */
Route::middleware(['auth', 'empresa', 'empresa.activa'])
    ->prefix('empresa')
    ->name('empresa.')
    ->group(function () {

        /*
     |--------------------------------------------------------------------------
     | DASHBOARD
     |--------------------------------------------------------------------------
     */
        Route::get('/dashboard', [EmpresaDashboardController::class , 'index'])->name('dashboard');
        Route::get('/usuario/dashboard', [UsuarioDashboardController::class , 'index'])->name('usuario.dashboard');
        Route::get('/novedades', [EmpresaDashboardController::class , 'novedades'])->name('novedades');

        /*
     |--------------------------------------------------------------------------
     | CLIENTES
     |--------------------------------------------------------------------------
     */
        Route::get('clientes/export', [ClientController::class , 'export'])->name('clientes.export');
        Route::post('clientes/import', [ClientController::class , 'import'])->name('clientes.import');

        Route::resource('turnos', App\Http\Controllers\Empresa\TurnoController::class);
        Route::get('/turnos-events', [App\Http\Controllers\Empresa\TurnoController::class, 'events'])->name('turnos.events');
        Route::get('/turnos/{turno}/checkout', [App\Http\Controllers\Empresa\TurnoController::class, 'checkout'])->name('turnos.checkout');
        
        // HUB DE RECEPCIÓN Y COLA DE ESPERA (NUEVO)
        Route::get('recepcion', [App\Http\Controllers\Empresa\ReceptionistController::class, 'index'])->name('recepcion.index');
        Route::get('api/recepcion/buscar', [App\Http\Controllers\Empresa\ReceptionistController::class, 'search'])->name('recepcion.search');
        Route::post('api/recepcion/arribo/{id}', [App\Http\Controllers\Empresa\ReceptionistController::class, 'markArrival'])->name('recepcion.arribo');
        Route::post('api/recepcion/estado/{id}', [App\Http\Controllers\Empresa\ReceptionistController::class, 'updateQueueState'])->name('recepcion.estado');
        Route::post('api/recepcion/estudios/{id}/subir', [App\Http\Controllers\Empresa\ReceptionistController::class, 'uploadStudy'])->name('recepcion.estudios.subir');
        Route::get('api/recepcion/estudios/{id}', [App\Http\Controllers\Empresa\ReceptionistController::class, 'getStudies'])->name('recepcion.estudios.listar');
        Route::post('api/recepcion/doctor/{id}/consultorio', [App\Http\Controllers\Empresa\ReceptionistController::class, 'updateDoctorOffice'])->name('recepcion.doctor.consultorio');
        // Flujo profundo de recepción: digitalizar estudios para cualquier paciente (con o sin turno), notas de admisión y bitácora del día
        Route::get('api/recepcion/pacientes', [App\Http\Controllers\Empresa\ReceptionistController::class, 'searchPatients'])->name('recepcion.pacientes');
        Route::post('api/recepcion/paciente/{client}/estudios', [App\Http\Controllers\Empresa\ReceptionistController::class, 'uploadPatientStudy'])->name('recepcion.estudios.paciente');
        Route::post('api/recepcion/nota-admision/{id}', [App\Http\Controllers\Empresa\ReceptionistController::class, 'saveAdmissionNote'])->name('recepcion.nota_admision');
        Route::get('api/recepcion/movimientos', [App\Http\Controllers\Empresa\ReceptionistController::class, 'dailyMovements'])->name('recepcion.movimientos');

        // SWITCH DE PERSPECTIVA CLÍNICA EN VIVO PARA OWNER / DIRECTOR MÉDICO
        Route::post('cambiar-vista-clinica', function (Request $request) {
            $user = auth()->user();
            if (!$user || !$user->puedeSimularVistaClinica()) {
                abort(403, 'Acción disponible solo para el Owner o Director de la clínica.');
            }
            $vista = trim((string) $request->input('vista_clinica', ''));
            $validas = ['clinica_general', 'odontologia', 'traumatologia', 'kinesiologia', 'cardiologia', 'ginecologia', 'pediatria', 'recepcion', 'multi_especialidad'];
            if ($vista === '' || $vista === 'real') {
                session()->forget('owner_vista_clinica');
                return back()->with('success', 'Volviste a tu vista real por defecto.');
            }
            if (in_array($vista, $validas, true)) {
                session(['owner_vista_clinica' => $vista]);
                return back()->with('success', 'Perspectiva clínica cambiada en vivo.');
            }
            return back();
        })->name('vista_clinica.switch');

        Route::resource('servicios', App\Http\Controllers\Empresa\ServicioController::class);
        Route::resource('especialidades', App\Http\Controllers\Empresa\EspecialidadController::class);

        // CERTIFICADOS QR (NUEVO)
        Route::get('certificados', [App\Http\Controllers\Empresa\MedicalCertificateController::class, 'index'])->name('certificados.index');
        Route::get('certificados/create', [App\Http\Controllers\Empresa\MedicalCertificateController::class, 'create'])->name('certificados.create');
        Route::post('certificados', [App\Http\Controllers\Empresa\MedicalCertificateController::class, 'store'])->name('certificados.store');
        Route::get('certificados/{id}/print', [App\Http\Controllers\Empresa\MedicalCertificateController::class, 'print'])->name('certificados.print');

        // CONFIGURACION TURNOS ONLINE (NUEVO)
        Route::get('turnos-config', [App\Http\Controllers\Empresa\TurnoController::class, 'onlineConfig'])->name('turnos.online-config');
        Route::post('turnos-config', [App\Http\Controllers\Empresa\TurnoController::class, 'saveOnlineConfig'])->name('turnos.online-config.save');



        // HISTORIA CLÍNICA (HCE)
        Route::resource('medical_records', App\Http\Controllers\Empresa\MedicalRecordController::class);
        Route::get('medical_records/{medical_record}/receta', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'printPrescription'])->name('medical_records.prescription');
        Route::get('clients/{client}/medical-history', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'patientHistory'])->name('medical_records.patient_history');
        Route::get('api/patients/{patient}/odontograma', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'apiPatientOdontograma'])->name('medical_records.api_odontograma');
        Route::get('api/patients/{patient}/interdisciplinary-summary', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'apiPatientInterdisciplinarySummary'])->name('medical_records.api_interdisciplinary_summary');
        Route::get('api/pacientes/busqueda-rapida', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'quickPatientSearch'])->name('medical_records.quick_search');
        Route::post('clients/{client}/guardar-mapa-especialidad', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'saveSpecialtyMap'])->name('medical_records.save_specialty_map');
        Route::post('medical_records/{medical_record}/attach', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'attachFile'])->name('medical_records.attach');

        // FARMACIA INTERNA (MÓDULO INDEPENDIENTE SWITCHABLE POR EL OWNER)
        Route::get('farmacia', [App\Http\Controllers\Empresa\FarmaciaController::class, 'index'])->name('farmacia.index');

        Route::get('/soporte', function() { 
            return "Módulo de Soporte Técnico y Tickets en desarrollo."; 
        })->name('soporte.index');

        Route::resource('affiliate_plans', App\Http\Controllers\Empresa\AffiliatePlanController::class);

        // AFILIADOS (PLAN MEDPLUS)
        Route::get('affiliates/export', [App\Http\Controllers\Empresa\AffiliateController::class, 'exportExcel'])->name('affiliates.export');
        Route::post('affiliates/import-excel', [App\Http\Controllers\Empresa\AffiliateController::class, 'importExcel'])->name('affiliates.import_excel');
        Route::resource('affiliates', App\Http\Controllers\Empresa\AffiliateController::class);
        Route::post('affiliates/generate-fees', [App\Http\Controllers\Empresa\AffiliateController::class, 'generateFees'])->name('affiliates.generate_fees');
        Route::get('affiliates/{client}/account', [App\Http\Controllers\Empresa\AffiliateController::class, 'accountStatement'])->name('affiliates.account');

        // SECTOR DE INTELIGENCIA ARTIFICIAL (IA)
        Route::get('sector-ia', [App\Http\Controllers\Empresa\AISectorController::class, 'index'])->name('ai.index');
        Route::get('sector-ia/importar-pacientes', [App\Http\Controllers\Empresa\AISectorController::class, 'importPatientsView'])->name('ai.import-patients');
        Route::post('sector-ia/analizar-archivo', [App\Http\Controllers\Empresa\AISectorController::class, 'analyzePatientsFile'])->name('ai.analyze-patients');
        Route::post('sector-ia/ejecutar-importacion', [App\Http\Controllers\Empresa\AISectorController::class, 'executePatientsImport'])->name('ai.execute-import-patients');
        Route::get('sector-ia/escanear-odontograma', [App\Http\Controllers\Empresa\AISectorController::class, 'scanOdontogramView'])->name('ai.scan-odontogram');
        Route::post('sector-ia/procesar-odontograma', [App\Http\Controllers\Empresa\AISectorController::class, 'processOdontogramImage'])->name('ai.process-odontogram-image');
        Route::post('sector-ia/guardar-odontograma-escaneado', [App\Http\Controllers\Empresa\AISectorController::class, 'saveScannedToPatient'])->name('ai.save-scanned-odontogram');
        Route::post('sector-ia/consulta-clinica', [App\Http\Controllers\Empresa\AISectorController::class, 'clinicalConsultation'])->name('ai.clinical-consultation');
        // Lectura de estudios de laboratorio con IA y almacenamiento en servidor de archivos pesados
        Route::post('sector-ia/leer-estudio', [App\Http\Controllers\Empresa\AISectorController::class, 'analyzeLabStudy'])->name('ai.read-study');
        // Redacción formal de informes médicos a partir de dictado por voz o borrador coloquial
        Route::post('sector-ia/redactar-informe', [App\Http\Controllers\Empresa\AISectorController::class, 'draftFormalMedicalReport'])->name('ai.draft-report');
        // Carga automática de facturas de compra de Farmacia con IA (proveedores y artículos con respeto de margen histórico)
        Route::get('sector-ia/facturas-compra', [App\Http\Controllers\Empresa\AISectorController::class, 'purchaseInvoiceView'])->name('ai.purchase-invoice');
        Route::post('sector-ia/facturas-compra/analizar', [App\Http\Controllers\Empresa\AISectorController::class, 'analyzePurchaseInvoice'])->name('ai.purchase-invoice.analyze');
        Route::post('sector-ia/facturas-compra/guardar', [App\Http\Controllers\Empresa\AISectorController::class, 'storePurchaseInvoice'])->name('ai.purchase-invoice.store');
        // Actualización masiva de listas de precios por lotes (chunks) con IA respetando fórmula de margen previa
        Route::get('sector-ia/listas-precios', [App\Http\Controllers\Empresa\AISectorController::class, 'priceListView'])->name('ai.price-list');
        Route::post('sector-ia/listas-precios/analizar', [App\Http\Controllers\Empresa\AISectorController::class, 'analyzePriceList'])->name('ai.price-list.analyze');
        Route::post('sector-ia/listas-precios/procesar-lote', [App\Http\Controllers\Empresa\AISectorController::class, 'processPriceListBatch'])->name('ai.price-list.process-batch');

        // OBRAS SOCIALES
        Route::get('obras_sociales/export', [App\Http\Controllers\Empresa\ObraSocialController::class, 'exportExcel'])->name('obras_sociales.export');
        Route::post('obras_sociales/import', [App\Http\Controllers\Empresa\ObraSocialController::class, 'importExcel'])->name('obras_sociales.import');
        Route::resource('obras_sociales', App\Http\Controllers\Empresa\ObraSocialController::class)->parameters(['obras_sociales' => 'obra_social']);
        Route::post('obras_sociales/simulate', [App\Http\Controllers\Empresa\ObraSocialController::class, 'simulateEligibility'])->name('obras_sociales.simulate');
        Route::post('clientes/quick-store', [ClientController::class, 'quickStore'])->name('clientes.quick-store');

        // HOSPITALIZACIÓN / INTERNACIONES (MODULAR)
        Route::get('hospitalization/dashboard', [App\Http\Controllers\Empresa\HospitalizationController::class, 'dashboard'])->name('hospitalization.dashboard');
        Route::get('hospitalization', [App\Http\Controllers\Empresa\HospitalizationController::class, 'index'])->name('hospitalization.index');
        Route::get('hospitalization/create', [App\Http\Controllers\Empresa\HospitalizationController::class, 'create'])->name('hospitalization.create');
        Route::post('hospitalization', [App\Http\Controllers\Empresa\HospitalizationController::class, 'store'])->name('hospitalization.store');
        Route::get('hospitalization/{hospitalization}/dossier', [App\Http\Controllers\Empresa\HospitalizationController::class, 'dossier'])->name('hospitalization.dossier');
        Route::post('hospitalization/{hospitalization}/transfer', [App\Http\Controllers\Empresa\HospitalizationController::class, 'transfer'])->name('hospitalization.transfer');
        Route::post('hospitalization/{hospitalization}/administrations', [App\Http\Controllers\Empresa\HospitalizationController::class, 'storeAdministration'])->name('hospitalization.administrations.store');
        Route::post('hospitalization/{hospitalization}/discharge', [App\Http\Controllers\Empresa\HospitalizationController::class, 'discharge'])->name('hospitalization.discharge');

        // HOSPITALIZACIÓN BILLING & REPORTS (NUEVO)
        Route::get('hospitalization/billing', [App\Http\Controllers\Empresa\HospitalizationBillingController::class, 'index'])->name('hospitalization.billing');
        Route::get('hospitalization/{id}/billing-report', [App\Http\Controllers\Empresa\HospitalizationBillingController::class, 'showReport'])->name('hospitalization.billing.report');
        Route::get('hospitalization/{id}/billing-report/excel', [App\Http\Controllers\Empresa\HospitalizationBillingController::class, 'exportExcel'])->name('hospitalization.billing.excel');
        Route::get('hospitalization/{id}/billing-report/pdf', [App\Http\Controllers\Empresa\HospitalizationBillingController::class, 'exportPdf'])->name('hospitalization.billing.pdf');

        // ABM DE INFRAESTRUCTURA (HABITACIONES Y CAMAS)
        Route::get('hospitalization/rooms', [App\Http\Controllers\Empresa\RoomController::class, 'index'])->name('hospitalization.rooms');
        Route::post('hospitalization/rooms', [App\Http\Controllers\Empresa\RoomController::class, 'storeRoom'])->name('hospitalization.rooms.store');
        Route::post('hospitalization/rooms/{room}/toggle', [App\Http\Controllers\Empresa\RoomController::class, 'toggleRoomStatus'])->name('hospitalization.rooms.toggle');
        Route::delete('hospitalization/rooms/{room}', [App\Http\Controllers\Empresa\RoomController::class, 'deleteRoom'])->name('hospitalization.rooms.delete');
        Route::post('hospitalization/beds', [App\Http\Controllers\Empresa\RoomController::class, 'storeBed'])->name('hospitalization.beds.store');
        Route::post('hospitalization/beds/{bed}/toggle-mantenimiento', [App\Http\Controllers\Empresa\RoomController::class, 'toggleBedMantenimiento'])->name('hospitalization.beds.toggle_mantenimiento');
        Route::delete('hospitalization/beds/{bed}', [App\Http\Controllers\Empresa\RoomController::class, 'deleteBed'])->name('hospitalization.beds.delete');
        Route::get('hospitalization/beds/{bed}/qr', [App\Http\Controllers\Empresa\RoomController::class, 'printBedQr'])->name('hospitalization.beds.qr');

        // ABM DE CONVENIOS B2B (MUNICIPALIDADES Y ENTIDADES EXTERNAS)
        Route::get('hospitalization/convenios', [App\Http\Controllers\Empresa\B2bConventionController::class, 'index'])->name('hospitalization.convenios');
        Route::post('hospitalization/convenios', [App\Http\Controllers\Empresa\B2bConventionController::class, 'store'])->name('hospitalization.convenios.store');
        Route::post('hospitalization/convenios/{id}/toggle', [App\Http\Controllers\Empresa\B2bConventionController::class, 'toggleStatus'])->name('hospitalization.convenios.toggle');

        Route::resource('clientes', ClientController::class)->except(['destroy', 'show']);
        Route::get('clientes/{client}', [App\Http\Controllers\Empresa\ClientAccountController::class, 'show'])->name('clientes.show');
        Route::post('clientes/{client}/recibos', [App\Http\Controllers\Empresa\ClientAccountController::class, 'storeReceipt'])->name('clientes.recibos.store');
        Route::post('clientes/{client}/aplicar-saldo', [App\Http\Controllers\Empresa\ClientAccountController::class, 'aplicarSaldoAFavor'])->name('clientes.aplicar_saldo');
        Route::get('clientes/{client}/deudas', [App\Http\Controllers\Empresa\ClientAccountController::class, 'apiGetDeudas'])->name('clientes.deudas.api');
        Route::get('clientes-portal', [ClientController::class, 'portalList'])->name('clientes.portal_list');
        Route::get('clientes/{client}/portal-link', [ClientController::class, 'getPortalLink'])->name('clientes.portal_link');

        /*
     |--------------------------------------------------------------------------
     | PAGOS / RECIBOS INDEPENDIENTES
     |--------------------------------------------------------------------------
     */
        Route::get('pagos', [App\Http\Controllers\Empresa\ReciboController::class, 'index'])->name('pagos.index');
        Route::get('pagos/create', [App\Http\Controllers\Empresa\ReciboController::class, 'create'])->name('pagos.create');
        Route::post('pagos', [App\Http\Controllers\Empresa\ReciboController::class, 'store'])->name('pagos.store');
        Route::get('pagos/{id}', [App\Http\Controllers\Empresa\ReciboController::class, 'show'])->name('pagos.show');
        Route::get('pagos/{id}/print', [App\Http\Controllers\Empresa\ReciboController::class, 'print'])->name('pagos.print');
        Route::post('pagos/{id}/references', [App\Http\Controllers\Empresa\ReciboController::class, 'updateReferences'])->name('pagos.update_references');

        /*
     |--------------------------------------------------------------------------
     | PROVEEDORES
     |--------------------------------------------------------------------------
     */
        Route::get('proveedores/cheques', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'chequesIndex'])->name('proveedores.cheques');
        Route::get('proveedores/{supplier}/cta_cte', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'show'])->name('proveedores.show');
        Route::post('proveedores/{supplier}/pagos', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'storePayment'])->name('proveedores.pagos.store');
        Route::post('proveedores/{supplier}/imputar', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'imputarMonto'])->name('proveedores.imputar');
        Route::post('proveedores/{supplier}/compra-manual', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'storeManualPurchase'])->name('proveedores.compra_manual');
        Route::get('proveedores/pagos/{orden}/pdf', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'downloadPayment'])->name('proveedores.pagos.pdf');
        
        // GESTIÓN DE RECIBOS DE PROVEEDORES (NUEVO)
        Route::resource('recibos-proveedores', App\Http\Controllers\Empresa\OrdenPagoController::class)->names('recibos-proveedores')->only(['index', 'create', 'store']);
        Route::get('api/supplier-deuda/{supplier}', [App\Http\Controllers\Empresa\OrdenPagoController::class, 'getDeudaApi'])->name('api.supplier_deuda');
        
        Route::resource('proveedores', SupplierController::class)->except(['destroy', 'show']);
        Route::get('proveedores-portal', [SupplierController::class, 'portalList'])->name('proveedores.portal_list');
        Route::get('proveedores/{supplier}/portal-link', [SupplierController::class, 'getPortalLink'])->name('proveedores.portal_link');

        /*
      |--------------------------------------------------------------------------
      | TESORERIA - BANCOS, CAJAS Y CHEQUES
      |--------------------------------------------------------------------------
      */
        Route::get('tesoreria', [App\Http\Controllers\Empresa\TesoreriaController::class, 'index'])->name('tesoreria.index');
        Route::get('tesoreria/proyeccion', [App\Http\Controllers\Empresa\TesoreriaController::class, 'proyeccion'])->name('tesoreria.proyeccion');
        Route::post('tesoreria/cuentas', [App\Http\Controllers\Empresa\TesoreriaController::class, 'storeCuenta'])->name('tesoreria.cuentas.store');
        Route::put('tesoreria/cuentas/{id}', [App\Http\Controllers\Empresa\TesoreriaController::class, 'updateCuenta'])->name('tesoreria.cuentas.update');
        Route::post('tesoreria/bank-accounts', [App\Http\Controllers\Empresa\TesoreriaController::class, 'storeBankAccount'])->name('tesoreria.bank-accounts.store');
        
        Route::get('tesoreria/cheques', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'chequesIndex'])->name('tesoreria.cheques.index');
        Route::post('tesoreria/cheques/{cheque}/status', [App\Http\Controllers\Empresa\SupplierAccountController::class, 'updateChequeStatus'])->name('tesoreria.cheques.status');
        
        Route::resource('tesoreria/chequeras', App\Http\Controllers\Empresa\ChequeraController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('tesoreria.chequeras');

        /*
      |--------------------------------------------------------------------------
      | GASTOS / EGRESOS
      |--------------------------------------------------------------------------
     */
        Route::resource('gastos', ExpenseController::class)->names('gastos');
        Route::post('gastos/upload-media', [ExpenseController::class, 'uploadMedia'])->name('gastos.uploadMedia');
        Route::resource('gastos_categorias', ExpenseCategoryController::class)->names('gastos_categorias')->parameters(['gastos_categorias' => 'category']);

        /*
     |--------------------------------------------------------------------------
     | COMPRAS
     |--------------------------------------------------------------------------
     */
        Route::get('/compras', [PurchaseController::class , 'index'])->name('compras.index');
        Route::get('/compras/create', [PurchaseController::class , 'create'])->name('compras.create');
        Route::post('/compras', [PurchaseController::class , 'store'])->name('compras.store');
        Route::get('/compras/{purchase}', [PurchaseController::class , 'show'])->name('compras.show');
        Route::get('/compras/{purchase}/edit', [PurchaseController::class , 'edit'])->name('compras.edit');
        Route::put('/compras/{purchase}', [PurchaseController::class , 'update'])->name('compras.update');
        Route::delete('/compras/{purchase}', [PurchaseController::class , 'destroy'])->name('compras.destroy');
        Route::get('/compras/ultimo-precio/{product}/{variant?}', [PurchaseController::class, 'getLastPrice'])->name('compras.ultimo_precio');
        Route::get('/compras/{purchase}/credit-note', [PurchaseController::class, 'creditNote'])->name('compras.credit_note');



        /*
     |--------------------------------------------------------------------------
     | CONFIGURACIÃ“N EMPRESA Y SOPORTE
     |--------------------------------------------------------------------------
     */
        Route::get('/configuracion', [ConfiguracionEmpresaController::class , 'index'])->name('configuracion.index');
        Route::post('/configuracion', [ConfiguracionEmpresaController::class , 'save'])->name('configuracion.save');
        Route::post('/configuracion/test-afip', [ConfiguracionEmpresaController::class , 'testAfip'])->name('configuracion.test_afip');
        Route::post('/configuracion/generar-cert', [ConfiguracionEmpresaController::class, 'generateCertificate'])->name('configuracion.generate_cert');
        Route::get('/configuracion/descargar-cert/{type}', [ConfiguracionEmpresaController::class, 'downloadCert'])->name('configuracion.download_cert');
        Route::get('/tax/search-cuit', [ConfiguracionEmpresaController::class, 'searchByCuit'])->name('tax.search_cuit');

        // MI SUSCRIPCIÃ“N (SaaS CLIENT PORTAL)
        Route::get('/mi-suscripcion', [\App\Http\Controllers\Empresa\SuscripcionController::class, 'index'])->name('suscripcion.index');
        Route::post('/mi-suscripcion/pago', [\App\Http\Controllers\Empresa\SuscripcionController::class, 'reportPayment'])->name('suscripcion.pago');


        // BÃ“VEDA DE RESGUARDO (BACKUPS)
        Route::get('/backup', [App\Http\Controllers\Empresa\BackupController::class, 'index'])->name('backup.index');
        Route::get('/backup/download', [App\Http\Controllers\Empresa\BackupController::class, 'download'])->name('backup.download');

        // LISTADOS MAESTROS
        Route::get('/listados/articulos', [ListadoController::class, 'articulos'])->name('listados.articulos');

        Route::resource('soporte', SupportTicketController::class)->names('soporte');
        Route::post('soporte/upload-media', [SupportTicketController::class, 'uploadMedia'])->name('soporte.uploadMedia');

        /*
     |--------------------------------------------------------------------------
     | STOCK / KARDEX
     |--------------------------------------------------------------------------
     */
        Route::get('/stock/kardex/{product}', [StockController::class , 'kardex'])->name('stock.kardex');
        Route::get('/stock/kardex/{product}/pdf', [StockController::class , 'exportPdf'])->name('stock.kardex.pdf');
        Route::get('/stock/kardex/{product}/excel', [StockController::class , 'exportExcel'])->name('stock.kardex.excel');

        Route::get('/stock', [StockController::class , 'index'])->name('stock.index');
        Route::get('/stock/valuation', [StockController::class , 'valuation'])->name('stock.valuation');
        Route::resource('units', App\Http\Controllers\Empresa\UnitController::class)->names('units');
        Route::get('/faltantes', [ReplenishmentController::class , 'index'])->name('stock.faltantes');

        // PRODUCCIÃ“N Y RECETAS (BOM)
        Route::resource('recipes', RecipeController::class);
        Route::post('/recipes/{recipe}/add-item', [RecipeController::class, 'addItem'])->name('recipes.addItem');
        Route::post('/recipes/{recipe}/produce', [RecipeController::class, 'produce'])->name('recipes.produce');
        Route::delete('/recipe-items/{item}', [RecipeController::class, 'removeItem'])->name('recipes.removeItem');
        Route::resource('production_orders', ProductionOrderController::class)->names('production_orders');
        Route::post('/production_orders/{production_order}/clone', [ProductionOrderController::class, 'clone'])->name('production_orders.clone');
        Route::get('/faltantes/export', [ReplenishmentController::class , 'export'])->name('stock.faltantes.export');
        Route::get('/faltantes/actividad/{product}', [ReplenishmentController::class , 'actividad'])->name('stock.faltantes.actividad');
        Route::patch('/stock/{product}', [StockController::class , 'update'])->name('stock.update');
        Route::post('/stock/config/{product}', [StockController::class , 'config'])->name('stock.config');

        /*
     |--------------------------------------------------------------------------
     | USUARIOS
     |--------------------------------------------------------------------------
     */
        Route::get('/usuarios', [UsuarioController::class , 'index'])->name('usuarios.index');
        Route::get('/usuarios/create', [UsuarioController::class , 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UsuarioController::class , 'store'])->name('usuarios.store');
        Route::patch('/usuarios/{usuario}', [UsuarioController::class , 'update'])->name('usuarios.update');
        Route::patch('/usuarios/{usuario}/toggle', [UsuarioController::class , 'toggle'])->name('usuarios.toggle');
        Route::patch('/usuarios/{usuario}/reset-password', [UsuarioController::class , 'resetPassword'])->name('usuarios.reset');
        Route::get('/usuarios/{user}/config-profesional', [App\Http\Controllers\Empresa\ProfessionalConfigController::class, 'edit'])->name('usuarios.config-profesional.edit');
        Route::post('/usuarios/{user}/config-profesional', [App\Http\Controllers\Empresa\ProfessionalConfigController::class, 'update'])->name('usuarios.config-profesional.update');


        /*
     |--------------------------------------------------------------------------
     | REPORTES
     |--------------------------------------------------------------------------
     */
        Route::get('/reportes', [ReporteController::class , 'panel'])->name('reportes.panel');
        Route::get('/reportes', [ReporteController::class , 'panel'])->name('reportes.panel');
        Route::get('/reportes/vendedores', [ReporteController::class , 'ventasVendedor'])->name('reportes.vendedores');
        Route::get('/reportes/caja-diaria', [ReporteController::class , 'cajaDiaria'])->name('reportes.caja_diaria');
        Route::get('/reportes/rentabilidad', [ReporteController::class , 'rentabilidad'])->name('reportes.rentabilidad');
        Route::get('/reportes/margen', [ReporteController::class , 'margenProducto'])->name('reportes.margen');
        Route::get('/reportes/categorias', [ReporteController::class , 'ventasCategoria'])->name('reportes.categorias');
        Route::get('/reportes/clientes-frecuentes', [ReporteController::class , 'clientesFrecuentes'])->name('reportes.clientes_frecuentes');
        Route::get('/reportes/por-hora', [ReporteController::class , 'ventasPorHora'])->name('reportes.por_hora');
        Route::get('/reportes/analisis-mensual', [ReporteController::class , 'analisisMensual'])->name('reportes.analisis_mensual');
        Route::get('/reportes/rendicion-medica', [ReporteController::class , 'rendicionMedica'])->name('reportes.rendicion_medica');
        
        Route::get('/reportes/ranking-productos', [ReporteController::class , 'rankingProductos'])->name('reportes.productos');
        Route::get('/reportes/ranking-clientes', [ReporteController::class , 'rankingClientes'])->name('reportes.clientes');
        Route::get('/reportes/ventas-fecha', [ReporteController::class , 'ventasPorFecha'])->name('reportes.ventas_fecha');
        Route::get('/reportes/ventas-fecha-detalle', [ReporteController::class , 'ventasDetallePorFecha'])->name('reportes.ventas_detalle');
        Route::get('/reportes/empresa', [ReporteController::class , 'empresa'])->name('reportes.empresa');
        Route::get('/reportes/export/pdf', [ReporteController::class , 'exportPdf'])->name('reportes.export.pdf');
        Route::get('/reportes/export/excel', [ReporteController::class , 'exportExcel'])->name('reportes.export.excel');

        /*
     |--------------------------------------------------------------------------
     | PRODUCTOS Y RUBROS
     |--------------------------------------------------------------------------
     */
        Route::get('products/export', [ProductController::class , 'export'])->name('products.export');
        Route::post('products/import', [ProductController::class , 'import'])->name('products.import');
        
        // ActualizaciÃ³n masiva de precios
        Route::get('products/bulk-price-update', [BulkPriceUpdateController::class, 'index'])->name('products.bulk-price-update');
        Route::post('products/bulk-price-update', [BulkPriceUpdateController::class, 'update'])->name('products.bulk-price-update.update');

        Route::resource('products', ProductController::class)->except(['show', 'destroy']);
        Route::get('products/{product}/labels', [LabelController::class, 'printSingle'])->name('products.labels.single');
        Route::get('labels-hub', [LabelController::class, 'index'])->name('labels.index');
        Route::post('labels-hub/generate', [LabelController::class, 'generate'])->name('labels.generate');

        // INVENTARIO MÃ“VIL (ESCÃNER)
        Route::get('inventory/scan', [App\Http\Controllers\Empresa\InventoryController::class, 'index'])->name('inventory_scan');
        Route::post('inventory/adjust', [App\Http\Controllers\Empresa\InventoryController::class, 'adjust'])->name('inventory_adjust');
        
        // Sesiones colaborativas
        Route::post('inventory/start', [App\Http\Controllers\Empresa\InventoryController::class, 'startSession'])->name('inventory_start');
        Route::post('inventory/stop', [App\Http\Controllers\Empresa\InventoryController::class, 'stopSession'])->name('inventory_stop');

        Route::resource('rubros', RubroController::class);

        Route::get('products/{product}/images/create', [ProductImageController::class , 'create'])->name('products.images.create');
        Route::post('products/{product}/images', [ProductImageController::class , 'store'])->name('products.images.store');
        Route::delete('products/{product}/images/{image}', [ProductImageController::class , 'destroy'])->name('products.images.destroy');

        Route::group(['prefix' => 'products/{product}/videos', 'as' => 'products.videos.'], function () {
            Route::get('/', [ProductVideoController::class , 'index'])->name('index');
            Route::post('/', [ProductVideoController::class , 'store'])->name('store');
            Route::delete('/{video}', [ProductVideoController::class , 'destroy'])->name('destroy');
        });

        /*
     |--------------------------------------------------------------------------
     | VENTAS / COMPROBANTES
     |--------------------------------------------------------------------------
     */
        Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
        Route::get('/ventas/manual', [VentaController::class, 'createManual'])->name('ventas.manual');
        Route::post('/ventas/manual', [VentaController::class, 'storeManual'])->name('ventas.store_manual');
        Route::get('/ventas/{venta}', [VentaController::class, 'show'])->name('ventas.show');
        Route::get('/ventas/{venta}/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
        Route::get('/ventas/{venta}/print-html', [VentaController::class, 'printHtml'])->name('ventas.print_html');
        Route::get('/ventas/{venta}/credit-note', [VentaController::class, 'creditNote'])->name('ventas.credit_note');
        Route::post('/ventas/{venta}/fiscalizar', [VentaController::class, 'fiscalizar'])->name('ventas.fiscalizar');
        Route::get('/ventas/{venta}/credit-note', [VentaController::class, 'creditNote'])->name('ventas.credit_note');

        /*
     |--------------------------------------------------------------------------
     | LOGÃSTICA / REMITOS (Pilar 1)
     |--------------------------------------------------------------------------
     */
        Route::get('/ventas/{venta}/entregar', [App\Http\Controllers\Empresa\RemitoController::class, 'create'])->name('ventas.entregar');
        Route::post('/ventas/{venta}/entregar', [App\Http\Controllers\Empresa\RemitoController::class, 'store'])->name('ventas.entregar.store');
        Route::get('/remitos', [App\Http\Controllers\Empresa\RemitoController::class, 'index'])->name('remitos.index');
        Route::get('/remitos/{remito}/pdf', [App\Http\Controllers\Empresa\RemitoController::class, 'pdf'])->name('remitos.pdf');

        // PRESUPUESTOS (NUEVO)
        Route::post('/presupuestos/{id}/clone', [App\Http\Controllers\Empresa\PresupuestoController::class, 'clone'])->name('presupuestos.clone');
        Route::post('/presupuestos/{id}/convertir-factura', [App\Http\Controllers\Empresa\PresupuestoController::class, 'convertirAFactura'])->name('presupuestos.convertir_factura');
        Route::get('/presupuestos/{presupuesto}/pdf', [App\Http\Controllers\Empresa\PresupuestoController::class, 'pdf'])->name('presupuestos.pdf');
        Route::resource('presupuestos', App\Http\Controllers\Empresa\PresupuestoController::class);

        /*
     |--------------------------------------------------------------------------
     | INTELIGENCIA LOGÃSTICA (Pilar 1 - Reportes Globales)
     |--------------------------------------------------------------------------
     */
        Route::get('/logistica/reporte', [App\Http\Controllers\Empresa\LogisticaController::class, 'index'])->name('logistica.reporte');

        /*
     |--------------------------------------------------------------------------
     | GESTIÃ“N DE PERSONAL (Pilar 2 - Rendimiento Operativo)
     |--------------------------------------------------------------------------
     */
        Route::get('/personal/rendimiento', [App\Http\Controllers\Empresa\PersonalController::class, 'index'])->name('personal.rendimiento');
        Route::get('/usuarios/{user}/desempeno', [App\Http\Controllers\Empresa\PersonalController::class, 'desempeno'])->name('usuarios.desempeno');

        // FICHAJE Y CAJA (Check-in/out)
        Route::post('/personal/check-in', [App\Http\Controllers\Empresa\AsistenciaController::class, 'checkIn'])->name('personal.checkin');
        Route::post('/personal/check-out', [App\Http\Controllers\Empresa\AsistenciaController::class, 'checkOut'])->name('personal.checkout');

        // GESTIÃ“N DE PUNTOS DE FICHAJE (QR)
        Route::get('/personal/asistencia/qr-management', [App\Http\Controllers\Empresa\AsistenciaQrController::class, 'showQr'])->name('personal.asistencia.qr');
        Route::get('/personal/asistencia/qr/{slug}', [App\Http\Controllers\Empresa\AsistenciaQrController::class, 'qrRegistro'])->name('personal.asistencia.qr-registro')->withoutMiddleware(['auth', 'empresa', 'empresa.activa']);

        // AUDITORÃA DE CAJAS (Pilar 2)
        Route::get('/personal/cajas', [App\Http\Controllers\Empresa\CajaAuditoriaController::class, 'index'])->name('personal.cajas.index');
        Route::get('/personal/cajas/{cierre}', [App\Http\Controllers\Empresa\CajaAuditoriaController::class, 'show'])->name('personal.cajas.show');



        // GASTO RÃPIDO (App MÃ³vil para Campo)
        Route::get('/personal/gastos/rapido', [App\Http\Controllers\Empresa\GastoRapidoController::class, 'create'])->name('gastos.quick');
        Route::post('/personal/gastos/rapido', [App\Http\Controllers\Empresa\GastoRapidoController::class, 'store'])->name('gastos.store-quick');

        // LISTADOS MAESTROS (Reportes Imprimibles)
        Route::get('/listados', [App\Http\Controllers\Empresa\ListadoController::class, 'index'])->name('listados.index');
        Route::get('/listados/articulos', [App\Http\Controllers\Empresa\ListadoController::class, 'articulos'])->name('listados.articulos');
        Route::get('/listados/clientes', [App\Http\Controllers\Empresa\ListadoController::class, 'clientes'])->name('listados.clientes');
        Route::get('/listados/cheques', [App\Http\Controllers\Empresa\ListadoController::class, 'cheques'])->name('listados.cheques');

        // UTILIDADES GPS (Dashboard LogÃ­stico)
        Route::get('/gps', [App\Http\Controllers\Empresa\GpsController::class, 'index'])->name('gps.index');
        Route::get('/gps/rutas', [App\Http\Controllers\Empresa\GpsController::class, 'rutas'])->name('gps.rutas');
        Route::get('/gps/search', [App\Http\Controllers\Empresa\GpsController::class, 'searchEntities'])->name('gps.search');
        Route::get('/gps/zonas-calientes', [App\Http\Controllers\Empresa\GpsController::class, 'zonasCalientes'])->name('gps.zonas_calientes');
        Route::get('/gps/heatmap-data', [App\Http\Controllers\Empresa\GpsController::class, 'getHeatmapData'])->name('gps.heatmap_data');
        Route::get('/gps/retiros-inteligentes', [App\Http\Controllers\Empresa\GpsController::class, 'retirosInteligentes'])->name('gps.retiros_inteligentes');
        Route::get('/gps/proveedores-data', [App\Http\Controllers\Empresa\GpsController::class, 'getSupplierLocations'])->name('gps.proveedores_data');
        Route::get('/gps/pedidos-pendientes', [App\Http\Controllers\Empresa\GpsController::class, 'getPendingDeliveries'])->name('gps.pedidos_pendientes');


        /*
     |--------------------------------------------------------------------------
     | POS
     |--------------------------------------------------------------------------
     */
        Route::get('/pos', [POSController::class , 'index'])->name('pos.index');
        Route::get('/pos/barcode', [POSController::class , 'buscarPorBarcode'])->name('pos.barcode');
        Route::post('/pos/checkout', [POSController::class , 'store'])->name('pos.checkout');

        /*
     |--------------------------------------------------------------------------
     | PEDIDOS POR CATÃLOGO
     |--------------------------------------------------------------------------
     */
        Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/pedidos/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::get('/pedidos/{order}/etiqueta', [OrderController::class, 'printLabel'])->name('orders.label');
        Route::get('/pedidos/{order}/picking', [OrderController::class, 'printPicking'])->name('orders.picking');

        /*
     |--------------------------------------------------------------------------
     | Ã“RDENES DE PEDIDO A PROVEEDORES
     |--------------------------------------------------------------------------
     */
        Route::get('/ordenes-pedido', [\App\Http\Controllers\Empresa\OrdenPedidoController::class, 'index'])->name('ordenes-pedido.index');
        Route::get('/ordenes-pedido/create', [\App\Http\Controllers\Empresa\OrdenPedidoController::class, 'create'])->name('ordenes-pedido.create');
        Route::post('/ordenes-pedido', [\App\Http\Controllers\Empresa\OrdenPedidoController::class, 'store'])->name('ordenes-pedido.store');
        Route::get('/ordenes-pedido/{id}', [\App\Http\Controllers\Empresa\OrdenPedidoController::class, 'show'])->name('ordenes-pedido.show');
        Route::post('/ordenes-pedido/{id}/convertir', [\App\Http\Controllers\Empresa\OrdenPedidoController::class, 'convertToPurchase'])->name('ordenes-pedido.convertir');
        Route::get('/ordenes-pedido/api/last-price', [\App\Http\Controllers\Empresa\OrdenPedidoController::class, 'getLastPrice'])->name('ordenes-pedido.last-price');

        // GESTIÓN DE TURNOS (NUEVO MODULAR)
        Route::get('turnos/events', [\App\Http\Controllers\Empresa\TurnoController::class, 'events'])->name('turnos.events');
        Route::resource('turnos', \App\Http\Controllers\Empresa\TurnoController::class);
        Route::resource('servicios', \App\Http\Controllers\Empresa\ServicioController::class);

        // LIQUIDACIONES A PROFESIONALES (NUEVO)
        Route::get('liquidaciones/pendientes', [\App\Http\Controllers\Empresa\LiquidacionController::class, 'getPendientes'])->name('liquidaciones.pendientes');
        Route::resource('liquidaciones', \App\Http\Controllers\Empresa\LiquidacionController::class);

        // MÓDULO MÉDICO (HISTORIA CLÍNICA Y AFILIADOS)
        Route::resource('historias-clinicas', \App\Http\Controllers\Empresa\MedicalRecordController::class)->names('medical_records');
        Route::get('pacientes/{client}/historia', [\App\Http\Controllers\Empresa\MedicalRecordController::class, 'patientHistory'])->name('patients.history');
        Route::post('historias-clinicas/{medical_record}/attach', [\App\Http\Controllers\Empresa\MedicalRecordController::class, 'attachFile'])->name('medical_records.attach_modular');
        
        Route::get('afiliados', [\App\Http\Controllers\Empresa\AffiliateController::class, 'index'])->name('affiliates.index');
        Route::post('afiliados/generar-cuotas', [\App\Http\Controllers\Empresa\AffiliateController::class, 'generateFees'])->name('affiliates.generate_fees');
        Route::get('afiliados/{client}/cuenta', [\App\Http\Controllers\Empresa\AffiliateController::class, 'accountStatement'])->name('affiliates.account');
    });


/* |-------------------------------------------------------------------------- | PORTALES PÃšBLICOS (PROVEEDORES Y CLIENTES) |-------------------------------------------------------------------------- */
Route::get('/portal/proveedor/{token}', [\App\Http\Controllers\SupplierPortalController::class, 'index'])->name('supplier.portal');
Route::get('/portal/proveedor/{token}/invoice/{id}', [\App\Http\Controllers\SupplierPortalController::class, 'downloadInvoice'])->name('supplier.portal.invoice');
Route::get('/portal/proveedor/{token}/payment/{id}', [\App\Http\Controllers\SupplierPortalController::class, 'downloadPayment'])->name('supplier.portal.payment');

// 1. PORTAL COMERCIAL Y CUENTA CORRIENTE
Route::get('/portal/cliente/{token}', [\App\Http\Controllers\ClientPortalController::class, 'index'])->name('client.portal');
Route::get('/portal/cliente/{token}/invoice/{id}', [\App\Http\Controllers\ClientPortalController::class, 'downloadInvoice'])->name('client.portal.invoice');
Route::get('/portal/cliente/{token}/payment/{id}', [\App\Http\Controllers\ClientPortalController::class, 'downloadPayment'])->name('client.portal.payment');
Route::get('/portal/cliente/{token}/simular-pago', [\App\Http\Controllers\ClientPortalController::class, 'paySimulator'])->name('client.portal.pay_simulator');

// 2. PORTAL DE TURNOS, OBLIGACIONES Y ACTIVIDADES (SALUD Y SEGUIMIENTO)
Route::get('/portal/paciente/{token}/turnos', [\App\Http\Controllers\ClientPortalController::class, 'healthPortal'])->name('client.health_portal');

/* |-------------------------------------------------------------------------- | CATÃLOGO PÃšBLICO |-------------------------------------------------------------------------- */
Route::get('/c/{empresa}', [CatalogController::class , 'index'])->name('catalog.index');
Route::get('/c/{empresa}/producto/{product}', [CatalogController::class , 'show'])->name('catalog.show');

// RESERVA Y PAGO DE TURNOS ONLINE (PUBLICO)
Route::get('/c/{empresa}/reservar-turno', [CatalogController::class, 'bookingPortal'])->name('catalog.booking');
Route::post('/c/{empresa}/reservar-turno', [CatalogController::class, 'confirmBooking'])->name('catalog.booking.confirm');
Route::get('/c/{empresa}/reservar-turno/pago/{turno}', [CatalogController::class, 'bookingPayment'])->name('catalog.booking.payment');
Route::get('/c/{empresa}/api/slots-ocupados', [CatalogController::class, 'occupiedSlots'])->name('catalog.booking.occupied-slots');

// SEGUIMIENTO DE TURNO EN VIVO PARA EL PACIENTE (PUBLICO Y MOVIL)
Route::get('/turno/{id}/seguimiento', [CatalogController::class, 'patientTurnoTracking'])->name('turno.seguimiento');
Route::post('/turno/{id}/confirmar-asistencia', [CatalogController::class, 'patientConfirmAttendance'])->name('turno.confirmar-asistencia');

// VALIDACION DE CERTIFICADOS QR (PUBLICO)
Route::get('/v/certificado/{codigo}', [App\Http\Controllers\Empresa\MedicalCertificateController::class, 'validatePublic'])->name('certificados.public-validate');


/* |-------------------------------------------------------------------------- | CHECKOUT |-------------------------------------------------------------------------- */
use App\Http\Controllers\CheckoutController;

Route::get('/checkout', [CheckoutController::class , 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class , 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class , 'success'])->name('checkout.success');
Route::get('/api/search-client', [CheckoutController::class , 'searchClient'])->name('checkout.searchClient');


/* |-------------------------------------------------------------------------- | API DASHBOARD RESUMEN |-------------------------------------------------------------------------- */
Route::middleware('auth')->get(
    '/empresa/dashboard/resumen',
[EmpresaDashboardController::class , 'resumen']
)->name('empresa.dashboard.resumen');


/* |-------------------------------------------------------------------------- | LOGOUT UNIVERSAL |-------------------------------------------------------------------------- */
Route::get('/logout', function (Request $request) {

    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');

})->name('logout.get');


/* |-------------------------------------------------------------------------- | CARRITO |-------------------------------------------------------------------------- */
use App\Http\Controllers\CartController;

Route::get('/cart', [CartController::class , 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class , 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class , 'remove'])->name('cart.remove');
Route::patch('/cart/update/{id}', [CartController::class , 'update'])->name('cart.update');

/* |-------------------------------------------------------------------------- | LOCAL MEDIA FALLBACK  |-------------------------------------------------------------------------- | Ruta de emergencia que sirve el archivo de forma directa a travÃ©s | de PHP para saltarse el bloqueo de Symphly Links de Hostinger. */
Route::get('/local-media/{path}', function ($path) {
    if (strpos($path, '..') !== false) {
        abort(404);
    }

    $fullPath = storage_path('app/public/' . ltrim($path, '/'));

    if (!file_exists($fullPath)) {
        // Si no existe lo que pide, mandamos el logo por defecto para que no se vea feo
        $defaultPath = public_path('images/logo_premium.png');
        if (file_exists($defaultPath)) {
            return response()->file($defaultPath, ['Content-Type' => 'image/png']);
        }
        abort(404);
    }

    // Usamos una detecciÃ³n de MIME mÃ¡s robusta (no depende de extensiones de PHP que pueden faltar)
    $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mimes = [
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp'
    ];
    $contentType = $mimes[$extension] ?? 'image/png';

    // Desactivamos cachÃ© para evitar ver logos viejos tras subir uno nuevo
    return response()->file($fullPath, [
        'Content-Type' => $contentType,
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Pragma' => 'no-cache',
        'Expires' => '0'
    ]);
})->where('path', '.*')->name('local.media');

// RUTA PÃšBLICA PARA ESCANEO POR QR (SIN AUTH)
Route::get('v/inv/{uuid}', [App\Http\Controllers\Empresa\InventoryController::class, 'guestAccess'])->name('inventory.guest-access');
Route::post('v/inv/adjust', [App\Http\Controllers\Empresa\InventoryController::class, 'adjust'])->name('inventory.guest-adjust');

// ðŸš¨ RUTA DE EMERGENCIA PARA REPARAR RUTAS EN PRODUCCIÃ“N ðŸš¨
Route::get('/reparar-rutas', function() {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return "âœ… Rutas y CachÃ© de ProducciÃ³n actualizadas con Ã©xito. Ya podÃ©s entrar al sistema.";
});

// PORTAL INDIVIDUAL PARA PROFESIONALES (ACCESO POR TOKEN)
Route::get('/portal/profesional/{token}', [App\Http\Controllers\ProfessionalPortalController::class, 'index'])->name('portal.profesional.index');
Route::post('/portal/profesional/{token}/llamar/{turno}', [App\Http\Controllers\ProfessionalPortalController::class, 'callPatientOnTv'])->name('portal.profesional.llamar');
Route::post('/portal/profesional/complete/{id}', [App\Http\Controllers\ProfessionalPortalController::class, 'completeTurno'])->name('portal.profesional.complete');
Route::post('/portal/profesional/enfermeria/administrar', [App\Http\Controllers\ProfessionalPortalController::class, 'storeNurseAdministration'])->name('portal.profesional.enfermeria.store');

// TRAZABILIDAD FÍSICA QR EN CAMA CLINICA (CON MIDDLEWARE AUTH)
Route::middleware('auth')->get('/portal/profesional/escanear-cama/{token}', [App\Http\Controllers\ProfessionalPortalController::class, 'verifyBedPresence'])->name('portal.profesional.cama.verify');

// PORTAL B2B DE CONVENIOS (MUNICIPALIDADES Y ENTIDADES EXTERNAS)
Route::get('/portal/agencia/{token}', [App\Http\Controllers\Portal\B2bConventionPortalController::class, 'showPortal'])->name('portal.agencia.dashboard');
Route::post('/portal/agencia/{token}/buscar', [App\Http\Controllers\Portal\B2bConventionPortalController::class, 'searchCertificates'])->name('portal.agencia.buscar');

// PORTAL PUBLICO DE TV DE SALA DE ESPERA (TURNERO)
Route::get('/portal/turnero/{slug}', [App\Http\Controllers\Portal\TurneroPortalController::class, 'index'])->name('portal.turnero.index');
Route::get('/portal/api/turnero/{slug}/activo', [App\Http\Controllers\Portal\TurneroPortalController::class, 'activeCall'])->name('portal.turnero.activo');

// ACCESOS CORTOS Y SIN RESTRICCIONES PARA MONITOR DE SALA (SMART TV)
Route::get('/demo', [App\Http\Controllers\Portal\TurneroPortalController::class, 'demo'])->name('portal.turnero.demo');
Route::get('/demo{pulgadas}', [App\Http\Controllers\Portal\TurneroPortalController::class, 'demo'])->where('pulgadas', '[0-9]{2}')->name('portal.turnero.demo_size');
Route::get('/tv/{codigo}/{pulgadas?}', [App\Http\Controllers\Portal\TurneroPortalController::class, 'byCode'])->where('pulgadas', '[0-9]{2}')->name('portal.turnero.by_code');

// PORTAL DE ACCESO EXCLUSIVO Y AISLADO POR CLÍNICA (MARCA BLANCA CON LOGO Y URL PROPIA)
Route::get('/clinica/{slug}', [App\Http\Controllers\Auth\ClinicLoginController::class, 'show'])->name('clinic.login');
Route::post('/clinica/{slug}', [App\Http\Controllers\Auth\ClinicLoginController::class, 'authenticate'])->name('clinic.login.submit');

// VERIFICACIÓN PÚBLICA DE RECETA MÉDICA ELECTRÓNICA POR CÓDIGO QR
Route::get('/verificar-receta/{medical_record}/{hash}', [App\Http\Controllers\Empresa\MedicalRecordController::class, 'verifyPrescriptionQr'])->name('receta.verify');



