<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardEstatistikuController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\IdCardController;
use App\Http\Controllers\KontratuFunsionariuController;
use App\Http\Controllers\MapaFeriasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuAuthorizationController;
use App\Http\Controllers\ArquivoController;
use App\Http\Controllers\SubformController;
use App\Http\Controllers\ConfigurasaunController;
use App\Http\Controllers\EstruturaOrganizasaunController;
use App\Http\Controllers\LoronMorisController;
use App\Http\Controllers\MensajenInternuController;
use App\Http\Controllers\PapanInformasaunController;
use App\Http\Controllers\MasterReferenciaController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceAdminController;
use App\Http\Controllers\AttendanceSettingController;
use App\Http\Controllers\RelatorioAtividadeController;
use App\Http\Controllers\GpsTrackingController;
use App\Http\Middleware\AttendanceAuthorizationMiddleware;

// Public routes
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// MFA / 2FA & Token-Based Password Reset
Route::get('/mfa/verify', [AuthController::class, 'showMfaForm'])->name('mfa.verify');
Route::post('/mfa/verify', [AuthController::class, 'verifyMfa'])->name('mfa.verify.post');
Route::post('/mfa/resend', [AuthController::class, 'resendMfa'])->name('mfa.resend');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset.post');

// Administrative Geo Data (Munisípiu -> Postu -> Suku -> Aldeia cascade)
Route::get('/api/geo/data', function () {
    $path = public_path('data/timor_geo.json');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
    return response()->json([]);
})->name('api.geo.data');

// Organization Structure (Diresaun Jerál -> Diresaun Nasionál -> Departamentu cascade live from DB)
Route::get('/api/org/data', function () {
    try {
        $gerais = \App\Models\DiresaunGeral::with(['diresoesNacionais' => function ($nq) {
            $nq->where('status', 'Ativu')->orderBy('naran', 'asc')
               ->with(['departamentos' => function ($dq) {
                   $dq->where('status', 'Ativu')->orderBy('naran', 'asc');
               }]);
        }])->where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        $tree = [];
        foreach ($gerais as $g) {
            $tree[$g->naran] = [];
            foreach ($g->diresoesNacionais as $dn) {
                $tree[$g->naran][$dn->naran] = $dn->departamentos->pluck('naran')->toArray();
            }
        }

        // Include unattached Diresaun Nasionál under "Diretu ba Ministériu / Gabinete"
        $unattached = \App\Models\DiresaunNacional::whereNull('diresaun_geral_id')
            ->where('status', 'Ativu')
            ->with(['departamentos' => function ($q) {
                $q->where('status', 'Ativu')->orderBy('naran', 'asc');
            }])->orderBy('naran', 'asc')->get();

        if ($unattached->isNotEmpty()) {
            $tree['Diretu ba Ministériu / Gabinete'] = [];
            foreach ($unattached as $udn) {
                $tree['Diretu ba Ministériu / Gabinete'][$udn->naran] = $udn->departamentos->pluck('naran')->toArray();
            }
        }

        return response()->json($tree, 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    } catch (\Throwable $e) {
        $path = public_path('data/timor_org_full.json');
        if (file_exists($path)) {
            return response(file_get_contents($path), 200, [
                'Content-Type' => 'application/json',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
            ]);
        }
        return response()->json([]);
    }
})->name('api.org.data');

// Salary Scale Data (Grau & Eskalaun -> Vencimento Saláriu)
Route::get('/api/salarios/data', function () {
    $path = public_path('data/timor_salarios.json');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
    return response()->json([]);
})->name('api.salarios.data');

// Cargo Data (Cargo -> Vencimento Cargo)
Route::get('/api/cargo/data', function () {
    $path = public_path('data/timor_cargo.json');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
    return response()->json([]);
})->name('api.cargo.data');

// Transporte Data (Município Servisu -> Subsídiu Transporte)
Route::get('/api/transporte/data', function () {
    $path = public_path('data/timor_transporte.json');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
    return response()->json([]);
})->name('api.transporte.data');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
        // Password edit routes for normal users
        Route::get('/user/password/edit', [UserController::class, 'editPassword'])->name('password.edit');
        Route::put('/user/password', [UserController::class, 'updatePassword'])->name('password.update');
        Route::post('/user/two-factor/toggle/{id?}', [UserController::class, 'toggleTwoFactor'])->name('user.two_factor.toggle');
        Route::post('/utilizadores/two-factor/toggle/{id}', [UserController::class, 'toggleTwoFactor'])->middleware('role:superadmin')->name('users.two_factor.toggle');
    // Dashboard (All roles: superadmin, admin, user)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard Estatístiku Funsionárius API & Exports (Superadmin & Admin)
    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::get('/api/dashboard-estatistiku/stats', [DashboardEstatistikuController::class, 'stats'])->name('dashboard.estatistiku.stats');
        Route::get('/api/dashboard-estatistiku/table', [DashboardEstatistikuController::class, 'tableData'])->name('dashboard.estatistiku.table');
        Route::get('/api/dashboard-estatistiku/detail/{id}', [DashboardEstatistikuController::class, 'detail'])->name('dashboard.estatistiku.detail');
        Route::get('/dashboard-estatistiku/export/excel', [DashboardEstatistikuController::class, 'exportExcel'])->name('dashboard.estatistiku.export_excel');
        Route::get('/dashboard-estatistiku/export/pdf', [DashboardEstatistikuController::class, 'exportPdf'])->name('dashboard.estatistiku.export_pdf');
    });

    // Loron Moris Funsionáriu (Birthday Module - All roles)
    Route::get('/loron-moris', [LoronMorisController::class, 'index'])->name('loron_moris.index');
    Route::get('/aniversarios', [LoronMorisController::class, 'index'])->name('aniversarios.index');

    // Mensajen Internu (Internal Messaging System - All authenticated roles)
    Route::get('/mensajen', [MensajenInternuController::class, 'index'])->name('mensajen.index');
    Route::post('/mensajen/haruka', [MensajenInternuController::class, 'sendMessage'])->name('mensajen.send');
    Route::get('/mensajen/mensajen-foun/{id}', [MensajenInternuController::class, 'getMessages'])->name('mensajen.get_messages');
    Route::post('/mensajen/diretu', [MensajenInternuController::class, 'startDirectChat'])->name('mensajen.start_direct');
    Route::post('/mensajen/grupu', [MensajenInternuController::class, 'createGroup'])->name('mensajen.create_group');
    Route::post('/mensajen/grupu/{id}/aumenta-membru', [MensajenInternuController::class, 'addMember'])->name('mensajen.add_member');
    Route::delete('/mensajen/grupu/{id}/hasai-membru/{userId}', [MensajenInternuController::class, 'removeMember'])->name('mensajen.remove_member');
    Route::get('/mensajen/download/{id}', [MensajenInternuController::class, 'downloadAttachment'])->name('mensajen.download');
    Route::delete('/mensajen/apaga/{id}', [MensajenInternuController::class, 'deleteMessage'])->name('mensajen.delete');
    Route::post('/mensajen/favoritu/{id}', [MensajenInternuController::class, 'toggleStar'])->name('mensajen.star');
    Route::post('/mensajen/presensa', [MensajenInternuController::class, 'updatePresence'])->name('mensajen.presence');
    Route::get('/api/mensajen/unread-count', [MensajenInternuController::class, 'getUnreadSummary'])->name('mensajen.unread_count');

    // Papan Informasaun Digital (Digital Notice Board - All roles)
    Route::get('/papan-informasaun', [PapanInformasaunController::class, 'index'])->name('papan_informasaun.index');
    Route::get('/papan-informasaun/kria', [PapanInformasaunController::class, 'create'])->name('papan_informasaun.create');
    Route::post('/papan-informasaun', [PapanInformasaunController::class, 'store'])->name('papan_informasaun.store');
    Route::get('/papan-informasaun/detallu/{id}', [PapanInformasaunController::class, 'show'])->name('papan_informasaun.show');
    Route::get('/papan-informasaun/{id}', [PapanInformasaunController::class, 'show']);
    Route::get('/papan-informasaun/{id}/edita', [PapanInformasaunController::class, 'edit'])->name('papan_informasaun.edit');
    Route::put('/papan-informasaun/{id}', [PapanInformasaunController::class, 'update'])->name('papan_informasaun.update');
    Route::delete('/papan-informasaun/{id}', [PapanInformasaunController::class, 'destroy'])->name('papan_informasaun.destroy');
    Route::get('/papan-informasaun/download/{id}', [PapanInformasaunController::class, 'downloadAttachment'])->name('papan_informasaun.download');
    Route::delete('/papan-informasaun/attachment/{id}', [PapanInformasaunController::class, 'deleteAttachment'])->name('papan_informasaun.delete_attachment');
    Route::get('/api/papan-informasaun/unread-count', [PapanInformasaunController::class, 'getUnreadSummary'])->name('papan_informasaun.unread_count');

    // Estrutura Organizasaun (Dynamic Organizational Chart - All roles)
    Route::get('/estrutura-organizasaun', [EstruturaOrganizasaunController::class, 'index'])->name('estrutura.index');
    Route::get('/estrutura-organizasaun/imprime', [EstruturaOrganizasaunController::class, 'printView'])->name('estrutura.print');
    Route::get('/api/estrutura/chart-data', [EstruturaOrganizasaunController::class, 'getChartData'])->name('api.estrutura.data');

    // Funcionarios - Create & Edit (Admin & Superadmin)
    // IMPORTANT: These static routes must come BEFORE the {id} wildcard routes
    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::get('/funcionarios/kria', [FuncionarioController::class, 'create'])->name('funcionarios.create');
        Route::get('/funcionarios/create', [FuncionarioController::class, 'create']);
        Route::post('/funcionarios', [FuncionarioController::class, 'store'])->name('funcionarios.store');
        Route::get('/funcionarios/{id}/edita', [FuncionarioController::class, 'edit'])->name('funcionarios.edit');
        Route::get('/funcionarios/{id}/edit', [FuncionarioController::class, 'edit']);
        Route::put('/funcionarios/{id}', [FuncionarioController::class, 'update'])->name('funcionarios.update');
    });

    // Funcionarios - View (All roles)
    // These wildcard routes are AFTER static routes to avoid swallowing /kria and /create
    Route::get('/funcionarios', [FuncionarioController::class, 'index'])->name('funcionarios.index');
    Route::get('/funcionarios/detallu/{id}', [FuncionarioController::class, 'show'])->name('funcionarios.show');
    Route::get('/funcionarios/{id}', [FuncionarioController::class, 'show']);

    // Funcionarios - Delete (Superadmin only)
    Route::middleware(['role:superadmin'])->group(function () {
        Route::delete('/funcionarios/{id}', [FuncionarioController::class, 'destroy'])->name('funcionarios.destroy');
        Route::delete('/funcionarios/{id}/subforms/{type}/{recordId}', [SubformController::class, 'destroy'])->name('subforms.destroy');
    });

    // Subforms Create & Update (Superadmin & Admin)
    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::post('/funcionarios/{id}/subforms/{type}', [SubformController::class, 'store'])->name('subforms.store');
        Route::put('/funcionarios/{id}/subforms/{type}/{recordId}', [SubformController::class, 'update'])->name('subforms.update');
    });

    // Reports & Exports (All roles)
    Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
    Route::get('/relatorios/esporta/excel', [RelatorioController::class, 'exportExcel'])->name('relatorios.excel');
    Route::get('/relatorios/esporta/pdf', [RelatorioController::class, 'exportPdf'])->name('relatorios.pdf');
    Route::get('/relatorios/ficha-biografica/{id}', [RelatorioController::class, 'fichaBiograficaPdf'])->name('relatorios.ficha');
    Route::get('/relatorios/ficha/{id}', [RelatorioController::class, 'fichaBiograficaPdf']);

    // Sistema Jerasaun ID Card Funsionáriu (CR80 Portrait 54 x 85.6 mm & Landscape 85.6 x 54 mm)
    Route::get('/id-card', [IdCardController::class, 'index'])->name('id_card.index');
    Route::get('/id-card/print-multiple', [IdCardController::class, 'printMultiple'])->name('id_card.print_multiple');
    Route::get('/id-card/{id}/print', [IdCardController::class, 'printCard'])->name('id_card.print');
    Route::get('/id-card/{id}/export-png', [IdCardController::class, 'exportPng'])->name('id_card.export_png');
    Route::get('/id-card/{id}/export-pdf', [IdCardController::class, 'exportPdf'])->name('id_card.export_pdf');

    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::post('/id-card/{id}/subform', [IdCardController::class, 'storeSubform'])->name('id_card.subform.store');
        Route::put('/id-card/{id}/subform/{recordId}', [IdCardController::class, 'updateSubform'])->name('id_card.subform.update');
    });
    Route::middleware(['role:superadmin'])->group(function () {
        Route::delete('/id-card/{id}/subform/{recordId}', [IdCardController::class, 'destroySubform'])->name('id_card.subform.destroy');
    });

    // Kontratu Funsionáriu (Automatic Termu Certu & Ajente Administrasaun Públiku Contracts + History + PDF Reports)
    Route::get('/kontratu', [KontratuFunsionariuController::class, 'index'])->name('kontratu.index');
    Route::get('/kontratu/api/employee/{id}', [KontratuFunsionariuController::class, 'employeeData'])->name('kontratu.api.employee');
    Route::get('/kontratu/relatoriu/print', [KontratuFunsionariuController::class, 'reportView'])->name('kontratu.report');
    Route::get('/kontratu/esporta/excel', [KontratuFunsionariuController::class, 'exportExcel'])->name('kontratu.excel');
    Route::get('/kontratu/esporta/pdf', [KontratuFunsionariuController::class, 'exportReportPdf'])->name('kontratu.report_pdf');
    Route::get('/kontratu/{id}/detallu', [KontratuFunsionariuController::class, 'show'])->name('kontratu.show');
    Route::get('/kontratu/{id}/preview', [KontratuFunsionariuController::class, 'preview'])->name('kontratu.preview');
    Route::get('/kontratu/{id}/print', [KontratuFunsionariuController::class, 'printContract'])->name('kontratu.print');
    Route::get('/kontratu/{id}/pdf', [KontratuFunsionariuController::class, 'downloadPdf'])->name('kontratu.pdf');

    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::post('/kontratu', [KontratuFunsionariuController::class, 'store'])->name('kontratu.store');
        Route::put('/kontratu/{id}', [KontratuFunsionariuController::class, 'update'])->name('kontratu.update');
        Route::post('/kontratu/{id}/renova', [KontratuFunsionariuController::class, 'renova'])->name('kontratu.renova');
    });
    Route::middleware(['role:superadmin'])->group(function () {
        Route::delete('/kontratu/{id}', [KontratuFunsionariuController::class, 'destroy'])->name('kontratu.destroy');
    });

    // Mapa Férias (Annual Leave Management, Holidays Calendar, Reports & PDF/Excel)
    Route::get('/mapa-ferias', [MapaFeriasController::class, 'index'])->name('ferias.index');
    Route::get('/mapa-ferias/relatoriu', [MapaFeriasController::class, 'relatoriu'])->name('ferias.relatoriu');
    Route::get('/mapa-ferias/relatoriu/print', [MapaFeriasController::class, 'reportPrint'])->name('ferias.relatoriu.print');
    Route::get('/mapa-ferias/relatoriu/pdf', [MapaFeriasController::class, 'reportPdf'])->name('ferias.relatoriu.pdf');
    Route::get('/mapa-ferias/esporta/excel', [MapaFeriasController::class, 'exportExcel'])->name('ferias.excel');
    Route::get('/mapa-ferias/kalendariu', [MapaFeriasController::class, 'kalendariu'])->name('ferias.kalendariu');
    Route::get('/mapa-ferias/feriados', [MapaFeriasController::class, 'feriadosIndex'])->name('ferias.feriados.index');
    Route::get('/mapa-ferias/api/employee/{id}', [MapaFeriasController::class, 'employeeData'])->name('ferias.api.employee');
    Route::get('/mapa-ferias/api/calculate', [MapaFeriasController::class, 'calculatePreview'])->name('ferias.api.calculate');
    Route::get('/mapa-ferias/{id}/detallu', [MapaFeriasController::class, 'show'])->name('ferias.show');
    Route::get('/mapa-ferias/{id}/print', [MapaFeriasController::class, 'printSingle'])->name('ferias.print');
    Route::get('/mapa-ferias/{id}/pdf', [MapaFeriasController::class, 'downloadSinglePdf'])->name('ferias.pdf');

    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::post('/mapa-ferias/feriados', [MapaFeriasController::class, 'feriadosStore'])->name('ferias.feriados.store');
        Route::put('/mapa-ferias/feriados/{id}', [MapaFeriasController::class, 'feriadosUpdate'])->name('ferias.feriados.update');
        Route::post('/mapa-ferias', [MapaFeriasController::class, 'store'])->name('ferias.store');
        Route::put('/mapa-ferias/{id}', [MapaFeriasController::class, 'update'])->name('ferias.update');
    });
    Route::middleware(['role:superadmin'])->group(function () {
        Route::delete('/mapa-ferias/feriados/{id}', [MapaFeriasController::class, 'feriadosDestroy'])->name('ferias.feriados.destroy');
        Route::delete('/mapa-ferias/{id}', [MapaFeriasController::class, 'destroy'])->name('ferias.destroy');
    });

    // Arquivos & Informações Legais
    Route::get('/arquivos', [ArquivoController::class, 'index'])->name('arquivos.index');
    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::post('/arquivos/legal', [ArquivoController::class, 'storeLegal'])->name('arquivos.legal.store');
    });

    // Menu Authorization request tracking (All authenticated roles)
    Route::post('/api/menu-authorizations/request-access', [MenuAuthorizationController::class, 'requestAccess'])->name('menu_auth.request');

    // Users Management (Superadmin only)
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/utilizadores', [UserController::class, 'index'])->name('users.index');
        Route::post('/utilizadores', [UserController::class, 'store'])->name('users.store');
        Route::put('/utilizadores/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/utilizadores/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // Superadmin Menu Authorization Controls (Karta Digital, GPS Tracking, Agenda Ministru)
        Route::post('/utilizadores/menu-autorizasaun/approve', [MenuAuthorizationController::class, 'approve'])->name('menu_auth.approve');
        Route::post('/utilizadores/menu-autorizasaun/reject', [MenuAuthorizationController::class, 'reject'])->name('menu_auth.reject');
        Route::post('/utilizadores/menu-autorizasaun/toggle', [MenuAuthorizationController::class, 'toggleActive'])->name('menu_auth.toggle');

        // Master Data Configuration (Superadmin only)
        // 0. Diresaun Jerál
        Route::get('/configurasaun/diresaun-geral', [ConfigurasaunController::class, 'diresaunGeralIndex'])->name('config.diresaun_geral.index');
        Route::post('/configurasaun/diresaun-geral', [ConfigurasaunController::class, 'diresaunGeralStore'])->name('config.diresaun_geral.store');
        Route::put('/configurasaun/diresaun-geral/{id}', [ConfigurasaunController::class, 'diresaunGeralUpdate'])->name('config.diresaun_geral.update');
        Route::delete('/configurasaun/diresaun-geral/{id}', [ConfigurasaunController::class, 'diresaunGeralDestroy'])->name('config.diresaun_geral.destroy');

        // 1. Diresaun Nasionál
        Route::get('/configurasaun/diresaun', [ConfigurasaunController::class, 'diresaunIndex'])->name('config.diresaun.index');
        Route::post('/configurasaun/diresaun', [ConfigurasaunController::class, 'diresaunStore'])->name('config.diresaun.store');
        Route::put('/configurasaun/diresaun/{id}', [ConfigurasaunController::class, 'diresaunUpdate'])->name('config.diresaun.update');
        Route::delete('/configurasaun/diresaun/{id}', [ConfigurasaunController::class, 'diresaunDestroy'])->name('config.diresaun.destroy');

        // 2. Departamentu
        Route::get('/configurasaun/departamentu', [ConfigurasaunController::class, 'departamentuIndex'])->name('config.departamentu.index');
        Route::post('/configurasaun/departamentu', [ConfigurasaunController::class, 'departamentuStore'])->name('config.departamentu.store');
        Route::put('/configurasaun/departamentu/{id}', [ConfigurasaunController::class, 'departamentuUpdate'])->name('config.departamentu.update');
        Route::delete('/configurasaun/departamentu/{id}', [ConfigurasaunController::class, 'departamentuDestroy'])->name('config.departamentu.destroy');

        // 2b. Secção (Cascade under Departamentu)
        Route::get('/configurasaun/seccao', [ConfigurasaunController::class, 'seccaoIndex'])->name('config.seccao.index');
        Route::post('/configurasaun/seccao', [ConfigurasaunController::class, 'seccaoStore'])->name('config.seccao.store');
        Route::put('/configurasaun/seccao/{id}', [ConfigurasaunController::class, 'seccaoUpdate'])->name('config.seccao.update');
        Route::delete('/configurasaun/seccao/{id}', [ConfigurasaunController::class, 'seccaoDestroy'])->name('config.seccao.destroy');

        // 3. Munisípiu
        Route::get('/configurasaun/municipio', [ConfigurasaunController::class, 'municipioIndex'])->name('config.municipio.index');
        Route::post('/configurasaun/municipio', [ConfigurasaunController::class, 'municipioStore'])->name('config.municipio.store');
        Route::put('/configurasaun/municipio/{id}', [ConfigurasaunController::class, 'municipioUpdate'])->name('config.municipio.update');
        Route::delete('/configurasaun/municipio/{id}', [ConfigurasaunController::class, 'municipioDestroy'])->name('config.municipio.destroy');

        // 4. Postu Administrativu
        Route::get('/configurasaun/posto', [ConfigurasaunController::class, 'postoIndex'])->name('config.posto.index');
        Route::post('/configurasaun/posto', [ConfigurasaunController::class, 'postoStore'])->name('config.posto.store');
        Route::put('/configurasaun/posto/{id}', [ConfigurasaunController::class, 'postoUpdate'])->name('config.posto.update');
        Route::delete('/configurasaun/posto/{id}', [ConfigurasaunController::class, 'postoDestroy'])->name('config.posto.destroy');

        // 5. Suku
        Route::get('/configurasaun/suco', [ConfigurasaunController::class, 'sucoIndex'])->name('config.suco.index');
        Route::post('/configurasaun/suco', [ConfigurasaunController::class, 'sucoStore'])->name('config.suco.store');
        Route::put('/configurasaun/suco/{id}', [ConfigurasaunController::class, 'sucoUpdate'])->name('config.suco.update');
        Route::delete('/configurasaun/suco/{id}', [ConfigurasaunController::class, 'sucoDestroy'])->name('config.suco.destroy');

        // 6. Aldeia
        Route::get('/configurasaun/aldeia', [ConfigurasaunController::class, 'aldeiaIndex'])->name('config.aldeia.index');
        Route::post('/configurasaun/aldeia', [ConfigurasaunController::class, 'aldeiaStore'])->name('config.aldeia.store');
        Route::put('/configurasaun/aldeia/{id}', [ConfigurasaunController::class, 'aldeiaUpdate'])->name('config.aldeia.update');
        Route::delete('/configurasaun/aldeia/{id}', [ConfigurasaunController::class, 'aldeiaDestroy'])->name('config.aldeia.destroy');

        // 7. Master Referénsia Funsionáriu (15 Campos Dropdown Reference CRUD)
        Route::get('/configurasaun/referensia', [MasterReferenciaController::class, 'index'])->name('config.referensia.index');
        Route::get('/configurasaun/referensia/{tipo}', [MasterReferenciaController::class, 'index'])->name('config.referensia.tipo');
        Route::post('/configurasaun/referensia', [MasterReferenciaController::class, 'store'])->name('config.referensia.store');
        Route::put('/configurasaun/referensia/{id}', [MasterReferenciaController::class, 'update'])->name('config.referensia.update');
        Route::delete('/configurasaun/referensia/{id}', [MasterReferenciaController::class, 'destroy'])->name('config.referensia.destroy');
        Route::post('/configurasaun/referensia/{id}/toggle', [MasterReferenciaController::class, 'toggleStatus'])->name('config.referensia.toggle');
        Route::post('/configurasaun/referensia/generate/{tipo?}', [MasterReferenciaController::class, 'generateDefaults'])->name('config.referensia.generate');
    });

    // Ajax Cascade API (Authenticated)
    Route::get('/api/config/diresoens-by-geral/{geralId}', [ConfigurasaunController::class, 'getDiresoensByGeral'])->name('api.config.diresoens');
    Route::get('/api/config/postos-by-municipio/{municipioId}', [ConfigurasaunController::class, 'getPostosByMunicipio'])->name('api.config.postos');
    Route::get('/api/config/sucos-by-posto/{postoId}', [ConfigurasaunController::class, 'getSucosByPosto'])->name('api.config.sucos');
    Route::get('/api/config/aldeias-by-suco/{sucoId}', [ConfigurasaunController::class, 'getAldeiasBySuco'])->name('api.config.aldeias');
    Route::get('/api/config/departamentos-by-diresaun/{diresaunId}', [ConfigurasaunController::class, 'getDepartamentosByDiresaun'])->name('api.config.departamentos');
    Route::get('/api/config/seccaos-by-departamento/{departamentoId}', [ConfigurasaunController::class, 'getSeccaosByDepartamento'])->name('api.config.seccaos');

    // =========================================================================
    // MÓDULO ABSÉNSIA DIJITÁL (DIGITAL ATTENDANCE SYSTEM)
    // =========================================================================

    // 1. User Attendance (Requires Attendance Authorization by Superadmin)
    Route::middleware([AttendanceAuthorizationMiddleware::class])->group(function () {
        Route::get('/absensia', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/absensia/clock', [AttendanceController::class, 'clock'])->name('attendance.clock');
        Route::get('/absensia/istoria', [AttendanceController::class, 'history'])->name('attendance.history');
        Route::get('/absensia/relatorio-ha-u', [AttendanceController::class, 'myReport'])->name('attendance.my_report');
    });

    // 2. Admin Attendance Management (Admin & Superadmin)
    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::get('/absensia/dashboard', [AttendanceAdminController::class, 'dashboard'])->name('attendance.dashboard');
        Route::get('/absensia/rejistu', [AttendanceAdminController::class, 'records'])->name('attendance.records');
        Route::get('/absensia/kalendariu', [AttendanceAdminController::class, 'calendar'])->name('attendance.calendar');
        Route::get('/absensia/relatoriu', [AttendanceAdminController::class, 'reports'])->name('attendance.reports');
        Route::get('/absensia/esporta/{format}', [AttendanceAdminController::class, 'export'])->name('attendance.export');

        // Working Days & Public Holidays
        Route::get('/absensia/loron-servisu', [AttendanceSettingController::class, 'workingDaysIndex'])->name('attendance.working_days.index');
        Route::post('/absensia/loron-servisu', [AttendanceSettingController::class, 'workingDaysUpdate'])->name('attendance.working_days.update');
        Route::get('/absensia/feriadu', [AttendanceSettingController::class, 'holidaysIndex'])->name('attendance.holidays.index');
        Route::post('/absensia/feriadu', [AttendanceSettingController::class, 'holidaysStore'])->name('attendance.holidays.store');
        Route::delete('/absensia/feriadu/{id}', [AttendanceSettingController::class, 'holidaysDestroy'])->name('attendance.holidays.destroy');

        // Emergency Meeting & Special Work Authorizations
        Route::get('/absensia/reuniaun-emerjensia', [AttendanceSettingController::class, 'emergencyIndex'])->name('attendance.emergency.index');
        Route::post('/absensia/reuniaun-emerjensia', [AttendanceSettingController::class, 'emergencyStore'])->name('attendance.emergency.store');
        Route::post('/absensia/reuniaun-emerjensia/{id}/status', [AttendanceSettingController::class, 'emergencyUpdateStatus'])->name('attendance.emergency.status');
        Route::get('/absensia/servisu-espesial', [AttendanceSettingController::class, 'specialWorkIndex'])->name('attendance.special_work.index');
        Route::post('/absensia/servisu-espesial', [AttendanceSettingController::class, 'specialWorkStore'])->name('attendance.special_work.store');

        // Face Enrollment & Registration Management (Superadmin & Admin)
        Route::get('/absensia/matrikula-oin', [AttendanceAdminController::class, 'faceEnrollmentIndex'])->name('attendance.face_enrollment.index');
        Route::post('/absensia/enroll-face', [AttendanceAdminController::class, 'enrollFace'])->name('attendance.enroll_face');
    });

    // 3. Superadmin-Only Attendance Permissions, Settings & Audit Logs
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/absensia/konfigurasaun', [AttendanceSettingController::class, 'settings'])->name('attendance.settings.index');
        Route::post('/absensia/konfigurasaun', [AttendanceSettingController::class, 'updateSettings'])->name('attendance.settings.update');

        // Oráriu Absénsia (Edita Oráriu 4 Pásu - Superadmin Only)
        Route::get('/absensia/orariu', [AttendanceSettingController::class, 'scheduleIndex'])->name('attendance.schedule.index');
        Route::post('/absensia/orariu', [AttendanceSettingController::class, 'scheduleUpdate'])->name('attendance.schedule.update');

        Route::get('/absensia/ip-whitelist', [AttendanceSettingController::class, 'ipIndex'])->name('attendance.ip.index');
        Route::post('/absensia/ip-whitelist', [AttendanceSettingController::class, 'ipStore'])->name('attendance.ip.store');
        Route::delete('/absensia/ip-whitelist/{id}', [AttendanceSettingController::class, 'ipDestroy'])->name('attendance.ip.destroy');

        Route::get('/absensia/autorizasaun', [AttendanceSettingController::class, 'permissionsIndex'])->name('attendance.permissions.index');
        Route::post('/absensia/autorizasaun', [AttendanceSettingController::class, 'permissionsStore'])->name('attendance.permissions.store');
        Route::post('/absensia/autorizasaun/{id}/toggle', [AttendanceSettingController::class, 'permissionsToggle'])->name('attendance.permissions.toggle');
        Route::delete('/absensia/autorizasaun/{id}', [AttendanceSettingController::class, 'permissionsDestroy'])->name('attendance.permissions.destroy');

        Route::get('/absensia/audit-logs', [AttendanceSettingController::class, 'auditLogs'])->name('attendance.audit_logs');
        Route::put('/absensia/relatoriu/edit', [AttendanceAdminController::class, 'updateReportRecord'])->name('attendance.reports.update');
        Route::delete('/absensia/relatoriu/delete', [AttendanceAdminController::class, 'deleteReportRecord'])->name('attendance.reports.delete');
    });

    // =========================================================================
    // RELATÓRIU ATIVIDADE DIÁRIA FUNSIONÁRIU MI
    // =========================================================================
    Route::prefix('relatorio-atividade')->name('relatorio_atividade.')->group(function () {
        Route::get('/dashboard', [RelatorioAtividadeController::class, 'dashboard'])->name('dashboard');
        Route::get('/report', [RelatorioAtividadeController::class, 'index'])->name('index');
        Route::get('/input', [RelatorioAtividadeController::class, 'create'])->name('create');
        Route::post('/input', [RelatorioAtividadeController::class, 'store'])->name('store');
        Route::get('/export-pdf', [RelatorioAtividadeController::class, 'exportPdf'])->name('exportPdf');
        Route::get('/{id}', [RelatorioAtividadeController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [RelatorioAtividadeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [RelatorioAtividadeController::class, 'update'])->name('update');
        Route::delete('/{id}', [RelatorioAtividadeController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/print', [RelatorioAtividadeController::class, 'printSingle'])->name('print');
        
        // Workflow Aprovasaun Hierárkiku
        Route::post('/{id}/aprova', [RelatorioAtividadeController::class, 'aprova'])->name('aprova');
        Route::post('/{id}/rejeita', [RelatorioAtividadeController::class, 'rejeita'])->name('rejeita');
        Route::post('/{id}/revisao', [RelatorioAtividadeController::class, 'revisao'])->name('revisao');
    });

    // =========================================================================
    // GPS TRACKING & FIELD WORK MONITORING SYSTEM – FUNSIONÁRIU MI
    // =========================================================================
    Route::middleware(['menu.auth:gps_tracking'])->prefix('gps')->name('gps.')->group(function () {
        Route::get('/dashboard', [GpsTrackingController::class, 'dashboard'])->name('dashboard');
        Route::get('/live', [GpsTrackingController::class, 'live'])->name('live');
        Route::get('/history', [GpsTrackingController::class, 'history'])->name('history');
        Route::get('/route/{id}', [GpsTrackingController::class, 'routeDetail'])->name('route.detail');
        Route::get('/reports', [GpsTrackingController::class, 'reports'])->name('reports');
        Route::get('/reports/pdf', [GpsTrackingController::class, 'exportPdf'])->name('exportPdf');

        // Pedidu Servisu Liur (Field Work)
        Route::get('/field-work', [GpsTrackingController::class, 'fieldWorkIndex'])->name('field_work.index');
        Route::get('/field-work/kria', [GpsTrackingController::class, 'fieldWorkCreate'])->name('field_work.create');
        Route::post('/field-work', [GpsTrackingController::class, 'fieldWorkStore'])->name('field_work.store');
        Route::post('/field-work/{id}/aprova', [GpsTrackingController::class, 'fieldWorkAprova'])->name('field_work.aprova');
        Route::post('/field-work/{id}/rejeita', [GpsTrackingController::class, 'fieldWorkRejeita'])->name('field_work.rejeita');

        // Employee Self Tracker
        Route::get('/my-tracker', [GpsTrackingController::class, 'myTracker'])->name('my_tracker');
        Route::post('/session/start', [GpsTrackingController::class, 'startSession'])->name('session.start');
        Route::post('/session/stop', [GpsTrackingController::class, 'stopSession'])->name('session.stop');

        // Geofencing Settings (Superadmin & Admin)
        Route::middleware(['role:superadmin,admin'])->group(function () {
            Route::get('/settings', [GpsTrackingController::class, 'settings'])->name('settings');
            Route::post('/settings/{id?}', [GpsTrackingController::class, 'updateGeofence'])->name('settings.update');
        });

        // AJAX / REST API Endpoints
        Route::post('/api/ping', [GpsTrackingController::class, 'apiPing'])->name('api.ping');
        Route::get('/api/live-positions', [GpsTrackingController::class, 'apiLivePositions'])->name('api.live_positions');
        Route::get('/api/session-route/{id}', [GpsTrackingController::class, 'apiSessionRoute'])->name('api.session_route');
    });

    // =========================================================================
    // MÓDULO KARTA DIGITAL – SISTEMA GESTAUN KARTA TAMA NO KARTA SAI (MI)
    // =========================================================================
    Route::middleware(['karta.auth'])->prefix('karta-digital')->name('karta_digital.')->group(function () {
        // Root redirect to Dashboard
        Route::get('/', fn() => redirect()->route('karta_digital.dashboard'));

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\KartaDigital\KartaDashboardController::class, 'index'])->name('dashboard');

        // Karta Tama
        Route::prefix('karta-tama')->name('karta_tama.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'index'])->name('index');
            Route::get('/kria', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'store'])->name('store');
            Route::get('/{id}', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'update'])->name('update');
            Route::post('/{id}/distribute', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'distribute'])->name('distribute');
            Route::post('/{id}/disposition', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'disposition'])->name('disposition');
            Route::post('/{id}/archive', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'archive'])->name('archive');
            Route::post('/{id}/annul', [\App\Http\Controllers\KartaDigital\KartaTamaController::class, 'annul'])->name('annul');
        });

        // Karta Sai
        Route::prefix('karta-sai')->name('karta_sai.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'index'])->name('index');
            Route::get('/kria', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'store'])->name('store');
            Route::get('/{id}', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'update'])->name('update');
            Route::post('/{id}/submit-approval', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'submitApproval'])->name('submit_approval');
            Route::post('/{id}/approve-action', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'approveAction'])->name('approve_action');
            Route::post('/{id}/send', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'send'])->name('send');
            Route::post('/{id}/archive', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'archive'])->name('archive');
            Route::post('/{id}/annul', [\App\Http\Controllers\KartaDigital\KartaSaiController::class, 'annul'])->name('annul');
        });

        // Distribuisaun Karta
        Route::prefix('distribuisaun')->name('distribuisaun.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KartaDigital\KartaDistribuisaunController::class, 'index'])->name('index');
            Route::post('/{id}/acknowledge', [\App\Http\Controllers\KartaDigital\KartaDistribuisaunController::class, 'acknowledge'])->name('acknowledge');
        });

        // Dispozisaun Karta
        Route::prefix('dispozisaun')->name('dispozisaun.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KartaDigital\KartaDispozisaunController::class, 'index'])->name('index');
            Route::post('/{id}/progress', [\App\Http\Controllers\KartaDigital\KartaDispozisaunController::class, 'updateProgress'])->name('progress');
        });

        // Folder / Arquivu Digital
        Route::prefix('folders')->name('folders.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KartaDigital\KartaFolderController::class, 'index'])->name('index');
        });

        // Relatóriu Karta
        Route::prefix('relatoriu')->name('relatoriu.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KartaDigital\KartaRelatorioController::class, 'index'])->name('index');
            Route::get('/print', [\App\Http\Controllers\KartaDigital\KartaRelatorioController::class, 'print'])->name('print');
            Route::get('/export-csv', [\App\Http\Controllers\KartaDigital\KartaRelatorioController::class, 'exportCsv'])->name('export_csv');
        });

        // Konfigurasaun (Superadmin)
        Route::prefix('konfigurasaun')->name('konfigurasaun.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KartaDigital\KartaKonfigurasaunController::class, 'index'])->name('index');
            Route::post('/permissions', [\App\Http\Controllers\KartaDigital\KartaKonfigurasaunController::class, 'storePermission'])->name('permissions.store');
            Route::delete('/permissions/{id}', [\App\Http\Controllers\KartaDigital\KartaKonfigurasaunController::class, 'revokePermission'])->name('permissions.revoke');
            Route::post('/institutions', [\App\Http\Controllers\KartaDigital\KartaKonfigurasaunController::class, 'storeInstitution'])->name('institutions.store');
            Route::put('/institutions/{id}', [\App\Http\Controllers\KartaDigital\KartaKonfigurasaunController::class, 'updateInstitution'])->name('institutions.update');
        });

        // Secure Attachment Downloads / Preview
        Route::get('/attachments/{id}/download', [\App\Http\Controllers\KartaDigital\KartaKonfigurasaunController::class, 'downloadAttachment'])->name('attachments.download');
        Route::get('/attachments/{id}/preview', [\App\Http\Controllers\KartaDigital\KartaKonfigurasaunController::class, 'previewAttachment'])->name('attachments.preview');
    });

    // =========================================================================
    // MÓDULO SUGESTÕES E CRÍTICA DIGITAL (MINISTÉRIO DO INTERIOR)
    // =========================================================================
    Route::prefix('sugestoes-critica')->name('sugestaun.')->group(function () {
        // Root redirect
        Route::get('/', fn() => redirect()->route('sugestaun.dashboard'));

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Sugestaun\SugestaunDashboardController::class, 'index'])->name('dashboard');

        // Submisaun Foun (Haruka Sugestaun / Krítika)
        Route::get('/haruka', [\App\Http\Controllers\Sugestaun\SugestaunSubmisaunController::class, 'create'])->name('create');
        Route::post('/haruka', [\App\Http\Controllers\Sugestaun\SugestaunSubmisaunController::class, 'store'])->name('store');
        Route::get('/sucesso', [\App\Http\Controllers\Sugestaun\SugestaunSubmisaunController::class, 'submittedSuccess'])->name('submitted_success');

        // Ha'u nia Submisaun (Author's personal submissions)
        Route::get('/submisaun-ha-u', [\App\Http\Controllers\Sugestaun\SugestaunSubmisaunController::class, 'mySubmissions'])->name('my_submissions');

        // Akompañamentu / Tracking Anónimu
        Route::get('/akompana', [\App\Http\Controllers\Sugestaun\SugestaunSubmisaunController::class, 'track'])->name('track');
        Route::post('/akompana/{id}/klarifikasaun', [\App\Http\Controllers\Sugestaun\SugestaunSubmisaunController::class, 'addClarification'])->name('add_clarification');

        // Inbox ba Destinatáriu / Superior Hierárkiku
        Route::get('/lista', [\App\Http\Controllers\Sugestaun\SugestaunInboxController::class, 'index'])->name('inbox');
        Route::get('/detallu/{id}', [\App\Http\Controllers\Sugestaun\SugestaunInboxController::class, 'show'])->name('show');
        Route::post('/detallu/{id}/responde', [\App\Http\Controllers\Sugestaun\SugestaunInboxController::class, 'respond'])->name('respond');
        Route::post('/detallu/{id}/encaminha', [\App\Http\Controllers\Sugestaun\SugestaunInboxController::class, 'forward'])->name('forward');
        Route::post('/detallu/{id}/rezolvidu', [\App\Http\Controllers\Sugestaun\SugestaunInboxController::class, 'markResolved'])->name('mark_resolved');
        Route::post('/detallu/{id}/arkiva', [\App\Http\Controllers\Sugestaun\SugestaunInboxController::class, 'archive'])->name('archive');
        Route::get('/anexu/{id}/download', [\App\Http\Controllers\Sugestaun\SugestaunInboxController::class, 'downloadAttachment'])->name('download_attachment');

        // Relatóriu & Analítika
        Route::get('/relatoriu', [\App\Http\Controllers\Sugestaun\SugestaunRelatorioController::class, 'index'])->name('relatoriu');
        Route::get('/relatoriu/export-csv', [\App\Http\Controllers\Sugestaun\SugestaunRelatorioController::class, 'export_csv'])->name('export_csv');
        Route::get('/relatoriu/print-pdf', [\App\Http\Controllers\Sugestaun\SugestaunRelatorioController::class, 'print_pdf'])->name('print_pdf');

        // Konfigurasaun (Superadmin / Admin)
        Route::middleware(['role:superadmin,admin'])->group(function () {
            Route::get('/konfigurasaun', [\App\Http\Controllers\Sugestaun\SugestaunConfigurasaunController::class, 'index'])->name('configurasaun');
            Route::post('/konfigurasaun/kategoria', [\App\Http\Controllers\Sugestaun\SugestaunConfigurasaunController::class, 'storeCategory'])->name('config.category.store');
            Route::post('/konfigurasaun/kategoria/{id}/toggle', [\App\Http\Controllers\Sugestaun\SugestaunConfigurasaunController::class, 'toggleCategory'])->name('config.category.toggle');
        });
    });

    // =========================================================================
    // MÓDULO AGENDA MINISTRU DO INTERIOR – SISTEMA DIGITAL INSTITUSIONÁL
    // =========================================================================
    Route::middleware(['menu.auth:agenda_ministru'])->prefix('agenda-ministru')->name('agenda.')->group(function () {
        // Root redirect
        Route::get('/', fn() => redirect()->route('agenda.dashboard'));

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Agenda\MinisterAgendaDashboardController::class, 'index'])->name('dashboard');

        // Kalendáriu Digital
        Route::get('/kalendariu', [\App\Http\Controllers\Agenda\MinisterAgendaCalendarController::class, 'index'])->name('calendar');
        Route::get('/api/events', [\App\Http\Controllers\Agenda\MinisterAgendaCalendarController::class, 'apiEvents'])->name('api.events');

        // Atividade Publikada / Lista Kompletu
        Route::get('/lista', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'index'])->name('index');

        // Kria Agenda Foun
        Route::get('/kria', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'create'])->name('create');
        Route::post('/kria', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'store'])->name('store');

        // Notifikasaun
        Route::get('/notifikasaun', [\App\Http\Controllers\Agenda\MinisterAgendaNotificationController::class, 'index'])->name('notifications');
        Route::post('/notifikasaun/{id}/lee', [\App\Http\Controllers\Agenda\MinisterAgendaNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifikasaun/lee-hotu', [\App\Http\Controllers\Agenda\MinisterAgendaNotificationController::class, 'markAllAsRead'])->name('notifications.read_all');

        // Relatóriu
        Route::get('/relatoriu', [\App\Http\Controllers\Agenda\MinisterAgendaRelatorioController::class, 'index'])->name('relatorio');
        Route::get('/relatoriu/print-pdf', [\App\Http\Controllers\Agenda\MinisterAgendaRelatorioController::class, 'exportPdf'])->name('export_pdf');
        Route::get('/relatoriu/export-csv', [\App\Http\Controllers\Agenda\MinisterAgendaRelatorioController::class, 'exportCsv'])->name('export_csv');

        // Konfigurasaun & Permisaun
        Route::middleware(['role:superadmin,admin'])->group(function () {
            Route::get('/konfigurasaun', [\App\Http\Controllers\Agenda\MinisterAgendaConfigurasaunController::class, 'index'])->name('configurasaun');
            Route::post('/konfigurasaun/kategoria', [\App\Http\Controllers\Agenda\MinisterAgendaConfigurasaunController::class, 'storeCategory'])->name('config.category.store');
            Route::post('/konfigurasaun/kategoria/{id}/toggle', [\App\Http\Controllers\Agenda\MinisterAgendaConfigurasaunController::class, 'toggleCategory'])->name('config.category.toggle');
            Route::post('/konfigurasaun/permisaun', [\App\Http\Controllers\Agenda\MinisterAgendaConfigurasaunController::class, 'updatePermissions'])->name('config.permissions.update');
        });

        // Detallu & Jestaun (Constrained to numbers only so it never collides with static routes)
        Route::get('/anexu/{id}/download', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'downloadAttachment'])->name('download_attachment');
        Route::get('/{id}', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'show'])->name('show')->whereNumber('id');
        Route::get('/{id}/edita', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'edit'])->name('edit')->whereNumber('id');
        Route::put('/{id}', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'update'])->name('update')->whereNumber('id');
        Route::delete('/{id}', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'destroy'])->name('destroy')->whereNumber('id');
        Route::post('/{id}/status', [\App\Http\Controllers\Agenda\MinisterAgendaController::class, 'updateStatus'])->name('update_status')->whereNumber('id');
    });

    // =========================================================================
    // MÓDULO CENTRALIZED SYSTEM CONTROL PANEL – KONFIGURASAUN SISTEMA
    // =========================================================================
    Route::middleware(['role:superadmin'])->prefix('konfigurasaun-sistema')->name('konfigurasaun_sistema.')->group(function () {
        Route::get('/', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'index'])->name('index');
        Route::get('/tab/{tab}', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'index'])->name('tab');
        Route::post('/update', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'update'])->name('update');
        Route::post('/logo-upload', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'uploadLogo'])->name('logo_upload');
        Route::post('/test-email', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'testEmail'])->name('test_email');
        Route::post('/backup/create', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'createBackup'])->name('backup.create');
        Route::get('/backup/download/{id}', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'downloadBackup'])->name('backup.download');
        Route::delete('/backup/{id}', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'deleteBackup'])->name('backup.delete');
        Route::post('/backup/restore/{id}', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'restoreBackup'])->name('backup.restore');
        Route::post('/clear-cache', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'clearCache'])->name('clear_cache');
        Route::post('/clear-audit-logs', [\App\Http\Controllers\KonfigurasaunSistemaController::class, 'clearAuditLogs'])->name('clear_audit_logs');
    });

    // =========================================================================
    // SYSTEM SECURITY CENTER (SUPERADMIN ONLY)
    // =========================================================================
    Route::middleware(['role:superadmin'])->prefix('security-center')->name('security_center.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SecurityCenterController::class, 'index'])->name('index');
        Route::post('/assessment', [\App\Http\Controllers\SecurityCenterController::class, 'runAssessment'])->name('run_assessment');
        Route::post('/backup/{id}/verify', [\App\Http\Controllers\SecurityCenterController::class, 'verifyBackup'])->name('backup.verify');
        Route::post('/incident/{id}', [\App\Http\Controllers\SecurityCenterController::class, 'updateIncident'])->name('incident.update');
        Route::get('/export/excel', [\App\Http\Controllers\SecurityCenterController::class, 'exportExcel'])->name('export_excel');
        Route::get('/export/pdf', [\App\Http\Controllers\SecurityCenterController::class, 'exportPdf'])->name('export_pdf');
    });
});
