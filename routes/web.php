<?php

use App\Http\Controllers\Admin\ProposalPdfController;
use App\Http\Controllers\Admin\RevenueExportController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Portal\ProposalPdfController as PortalProposalPdfController;
use App\Http\Controllers\SeoController;
use App\Livewire\Admin\Catalog;
use App\Livewire\Admin\Clients\Index as ClientsIndex;
use App\Livewire\Admin\Clients\Show as ClientsShow;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Inquiries\Index as InquiriesIndex;
use App\Livewire\Admin\Projects\Index as ProjectsIndex;
use App\Livewire\Admin\Projects\Show as ProjectsShow;
use App\Livewire\Admin\Proposals\Editor as ProposalEditor;
use App\Livewire\Admin\Revenue;
use App\Livewire\Admin\Services\Index as ServicesIndex;
use App\Livewire\Admin\Services\Show as ServicesShow;
use App\Livewire\Admin\Templates;
use App\Livewire\Admin\Users;
use App\Livewire\Portal\Dashboard as PortalDashboard;
use App\Livewire\Portal\ForgotPassword as PortalForgotPassword;
use App\Livewire\Portal\Login as PortalLogin;
use App\Livewire\Portal\ResetPassword as PortalResetPassword;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

/*
| Panel de administración: Fortify (guard web) + permisos de Spatie por módulo.
| Las Policies vuelven a comprobar cada acción dentro de los componentes.
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::livewire('/', Dashboard::class)->name('dashboard');

    Route::middleware('permission:clientes.ver')->group(function (): void {
        Route::livewire('/clientes', ClientsIndex::class)->name('clients.index');
        Route::livewire('/clientes/{client}', ClientsShow::class)->name('clients.show');
        Route::livewire('/clientes/{client}/portal', PortalDashboard::class)->name('clients.portal-preview');
        Route::livewire('/consultas', InquiriesIndex::class)->name('inquiries.index');
        Route::livewire('/dominios', ServicesIndex::class)->name('services.index');
        Route::livewire('/dominios/{service}', ServicesShow::class)->name('services.show');
    });

    Route::middleware('permission:propuestas.gestionar')->group(function (): void {
        Route::livewire('/clientes/{client}/propuestas/{proposal?}', ProposalEditor::class)->name('proposals.editor');
        Route::get('/propuestas/{proposal}/pdf', [ProposalPdfController::class, 'download'])->name('proposals.pdf');
        Route::get('/propuestas/{proposal}/vista', [ProposalPdfController::class, 'preview'])->name('proposals.preview');
        Route::livewire('/catalogo', Catalog::class)->name('catalog');
    });

    Route::middleware('permission:finanzas.ver')->group(function (): void {
        Route::livewire('/proyectos', ProjectsIndex::class)->name('projects.index');
        Route::livewire('/proyectos/{project}', ProjectsShow::class)->name('projects.show');
        Route::livewire('/ingresos', Revenue::class)->name('revenue');
        Route::get('/ingresos/exportar', RevenueExportController::class)->name('revenue.export');
    });

    Route::livewire('/plantillas', Templates::class)->middleware('permission:plantillas.editar')->name('templates');
    Route::livewire('/usuarios', Users::class)->middleware('permission:usuarios.gestionar')->name('users');
});

/*
| Archivos privados (vouchers y manuales): equipo o cliente dueño; cada acción revisa su Policy.
*/
Route::middleware('auth:web,client')->prefix('archivos')->name('files.')->group(function (): void {
    Route::get('/vouchers/proyectos/{payment}', [FileController::class, 'projectVoucher'])->name('project-voucher');
    Route::get('/vouchers/servicios/{payment}', [FileController::class, 'serviceVoucher'])->name('service-voucher');
    Route::get('/manuales/{manual}', [FileController::class, 'manual'])->name('manual');
});

/*
| Portal de clientes (guard "client").
*/
Route::prefix('portal')->name('portal.')->group(function (): void {
    Route::middleware('guest:client')->group(function (): void {
        Route::livewire('/ingresar', PortalLogin::class)->name('login');
        Route::livewire('/recuperar', PortalForgotPassword::class)->name('password.request');
        Route::livewire('/restablecer/{token}', PortalResetPassword::class)->name('password.reset');
    });

    Route::middleware('auth:client')->group(function (): void {
        Route::livewire('/', PortalDashboard::class)->name('dashboard');
        Route::get('/propuestas/{proposal}/pdf', PortalProposalPdfController::class)->name('proposals.pdf');
    });
});
