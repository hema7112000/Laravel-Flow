<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\ProfessionalController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::get('/2fa/setup', [TwoFactorController::class, 'showSetupForm'])->name('auth.2fa.setup');
    Route::post('/2fa/confirm', [TwoFactorController::class, 'confirmSetup'])->name('auth.2fa.confirm');
    Route::get('/2fa/verify', [TwoFactorController::class, 'showVerifyForm'])->name('auth.2fa.verify');
    Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->name('auth.2fa.check');
    
    Route::middleware(['2fa'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/system-overview', [DashboardController::class, 'systemOverview'])->name('system-overview');
        Route::get('/ops-dashboard', [DashboardController::class, 'opsDashboard'])->name('ops-dashboard');
        Route::get('/team-management', [DashboardController::class, 'teamManagement'])->name('team-management');
        Route::get('/ticket-queue', [DashboardController::class, 'ticketQueue'])->name('ticket-queue');
        Route::post('/toggle-context', [DashboardController::class, 'toggleContextMode'])->name('toggle-context');
        
        Route::middleware(['permission:view customers'])->group(function () {
            Route::resource('customers', CustomerController::class);
        });
        
        Route::middleware(['permission:view professionals'])->group(function () {
            Route::resource('professionals', ProfessionalController::class);
            Route::post('professionals/{professional}/approve-kyc', [ProfessionalController::class, 'approveKyc'])
                ->middleware('permission:approve kyc')->name('professionals.approve-kyc');
            Route::post('professionals/{professional}/reject-kyc', [ProfessionalController::class, 'rejectKyc'])
                ->middleware('permission:reject kyc')->name('professionals.reject-kyc');
        });
        
        Route::middleware(['permission:view bookings'])->group(function () {
            Route::resource('bookings', BookingController::class);
        });
        
        Route::middleware(['role:super-admin|admin'])->group(function () {
            Route::resource('service-categories', ServiceCategoryController::class);
        });
        
        Route::middleware(['permission:view payments'])->group(function () {
            Route::resource('payments', PaymentController::class)->only(['index', 'show']);
        });
        
        Route::middleware(['permission:view payouts'])->group(function () {
            Route::resource('payouts', PayoutController::class)->only(['index', 'show']);
        });
        
        Route::middleware(['permission:process refunds'])->group(function () {
            Route::resource('refunds', RefundController::class);
            Route::post('refunds/{refund}/approve', [RefundController::class, 'approve'])
                ->middleware('permission:approve refunds')->name('refunds.approve');
            Route::post('refunds/{refund}/reject', [RefundController::class, 'reject'])
                ->middleware('permission:approve refunds')->name('refunds.reject');
        });
        
        Route::middleware(['permission:view tickets'])->group(function () {
            Route::resource('tickets', TicketController::class);
            Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign'])
                ->middleware('permission:manage tickets')->name('tickets.assign');
            Route::post('tickets/{ticket}/respond', [TicketController::class, 'respond'])
                ->middleware('permission:manage tickets')->name('tickets.respond');
        });
        
        Route::middleware(['permission:view audit logs'])->group(function () {
            Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
            Route::get('audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
        });
    });
});
