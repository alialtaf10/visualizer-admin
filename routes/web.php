<?php
// routes/web.php - Complete Multi-Tenant SaaS Routes with Activity Logs
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TenantAdminController;
use App\Http\Controllers\DraftController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ActivityLogController;

// ==================== GUEST ROUTES ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth', 'tenant.access'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // ==================== SUPER ADMIN ROUTES ====================
    Route::middleware(['role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        
        // ==================== TENANT MANAGEMENT ====================
        Route::prefix('tenants')->name('tenants.')->group(function () {
            Route::get('/', [TenantController::class, 'index'])->name('index');
            Route::get('/create', [TenantController::class, 'create'])->name('create');
            Route::post('/', [TenantController::class, 'store'])->name('store');
            Route::get('/{tenant}', [TenantController::class, 'show'])->name('show');
            Route::get('/{tenant}/edit', [TenantController::class, 'edit'])->name('edit');
            Route::put('/{tenant}', [TenantController::class, 'update'])->name('update');
            Route::delete('/{tenant}', [TenantController::class, 'destroy'])->name('destroy');
            Route::patch('/{tenant}/suspend', [TenantController::class, 'suspend'])->name('suspend');
            Route::patch('/{tenant}/activate', [TenantController::class, 'activate'])->name('activate');
        });
        
        // ==================== PLAN MANAGEMENT ====================
        Route::prefix('plans')->name('plans.')->group(function () {
            Route::get('/', [PlanController::class, 'index'])->name('index');
            Route::get('/create', [PlanController::class, 'create'])->name('create');
            Route::post('/', [PlanController::class, 'store'])->name('store');
            Route::get('/{plan}', [PlanController::class, 'show'])->name('show');
            Route::get('/{plan}/edit', [PlanController::class, 'edit'])->name('edit');
            Route::put('/{plan}', [PlanController::class, 'update'])->name('update');
            Route::delete('/{plan}', [PlanController::class, 'destroy'])->name('destroy');
        });
        
        // ==================== MODULE MANAGEMENT ====================
        Route::prefix('modules')->name('modules.')->group(function () {
            Route::get('/', [ModuleController::class, 'index'])->name('index');
            Route::get('/create', [ModuleController::class, 'create'])->name('create');
            Route::post('/', [ModuleController::class, 'store'])->name('store');
            Route::get('/{module}/edit', [ModuleController::class, 'edit'])->name('edit');
            Route::put('/{module}', [ModuleController::class, 'update'])->name('update');
            Route::delete('/{module}', [ModuleController::class, 'destroy'])->name('destroy');
            Route::post('/{module}/toggle', [ModuleController::class, 'toggle'])->name('toggle');
        });
        
        // ==================== REPORTS & ANALYTICS ====================
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'platformReports'])->name('index');
            Route::get('/tenants', [ReportController::class, 'tenantAnalytics'])->name('tenants');
            Route::get('/revenue', [ReportController::class, 'revenueReports'])->name('revenue');
            Route::get('/modules', [ReportController::class, 'moduleAdoption'])->name('modules');
        });
        
        // ==================== AUDIT LOGS ====================
        Route::prefix('audit')->name('audit.')->group(function () {
            Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs');
            Route::get('/logs/{log}', [ActivityLogController::class, 'show'])->name('show');
            Route::get('/export', [ActivityLogController::class, 'export'])->name('export');
            Route::delete('/cleanup', [ActivityLogController::class, 'cleanup'])->name('cleanup');
            Route::get('/stats', [ActivityLogController::class, 'stats'])->name('stats');
        });
        
        // ==================== IMPERSONATION ====================
        Route::post('/impersonate/{user}', [UserController::class, 'impersonate'])->name('impersonate');
        Route::post('/leave-impersonate', [UserController::class, 'leaveImpersonate'])->name('leave.impersonate');
        
        // ==================== SYSTEM SETTINGS ====================
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SuperAdminController::class, 'settings'])->name('index');
            Route::post('/', [SuperAdminController::class, 'updateSettings'])->name('update');
            Route::get('/backup', [SuperAdminController::class, 'backup'])->name('backup');
            Route::get('/maintenance', [SuperAdminController::class, 'maintenance'])->name('maintenance');
        });
    });
    
    // ==================== TENANT ROUTES ====================
    Route::prefix('tenant')->name('tenant.')->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [TenantAdminController::class, 'dashboard'])->name('dashboard');
        
        // ==================== USER MANAGEMENT (Tenant Admin Only) ====================
        Route::prefix('users')->name('users.')->middleware(['role:tenant_admin'])->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
        });
        
        // ==================== MODULE LICENSING (Tenant Admin Only) ====================
        Route::prefix('modules')->name('modules.')->middleware(['role:tenant_admin'])->group(function () {
            Route::get('/manage', [TenantAdminController::class, 'modules'])->name('manage');
            Route::post('/{module}/toggle', [TenantAdminController::class, 'toggleModule'])->name('toggle');
            Route::get('/available', [TenantAdminController::class, 'availableModules'])->name('available');
        });
        
        // ==================== DRAFT MANAGEMENT ====================
        Route::prefix('drafts')->name('drafts.')->group(function () {
            Route::get('/', [DraftController::class, 'index'])->name('index');
            Route::get('/create', [DraftController::class, 'create'])->name('create');
            Route::post('/', [DraftController::class, 'store'])->name('store');
            Route::get('/{draft}', [DraftController::class, 'show'])->name('show');
            Route::get('/{draft}/edit', [DraftController::class, 'edit'])->name('edit');
            Route::put('/{draft}', [DraftController::class, 'update'])->name('update');
            Route::delete('/{draft}', [DraftController::class, 'destroy'])->name('destroy');
            Route::get('/{draft}/json', [DraftController::class, 'getJson'])->name('json');
            Route::get('/{draft}/view', [DraftController::class, 'show'])->name('view');
            Route::post('/{draft}/duplicate', [DraftController::class, 'duplicate'])->name('duplicate');
            Route::post('/{draft}/order', [DraftController::class, 'markAsOrdered'])->name('order');
        });
        
        // ==================== PRODUCT MANAGEMENT ====================
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::post('/', [ProductController::class, 'store'])->name('store');
            Route::get('/{product}', [ProductController::class, 'show'])->name('show');
            Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [ProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-delete', [ProductController::class, 'bulkDelete'])->name('bulk-delete');
            Route::post('/import', [ProductController::class, 'import'])->name('import');
            Route::get('/export', [ProductController::class, 'export'])->name('export');
        });
        
        // ==================== DESIGN REGISTRY ====================
        Route::prefix('designs')->name('designs.')->group(function () {
            Route::get('/', [\App\Http\Controllers\DesignController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\DesignController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\DesignController::class, 'store'])->name('store');
            Route::get('/{design}', [\App\Http\Controllers\DesignController::class, 'show'])->name('show');
            Route::get('/{design}/edit', [\App\Http\Controllers\DesignController::class, 'edit'])->name('edit');
            Route::put('/{design}', [\App\Http\Controllers\DesignController::class, 'update'])->name('update');
            Route::delete('/{design}', [\App\Http\Controllers\DesignController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->name('create');
            Route::post('/', [CategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
        });

        // ==================== ATTACHMENT REGISTRY ====================
        Route::prefix('attachments')->name('attachments.')->group(function () {
            Route::get('/', [\App\Http\Controllers\AttachmentController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\AttachmentController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\AttachmentController::class, 'store'])->name('store');
            Route::get('/{attachment}/edit', [\App\Http\Controllers\AttachmentController::class, 'edit'])->name('edit');
            Route::put('/{attachment}', [\App\Http\Controllers\AttachmentController::class, 'update'])->name('update');
            Route::delete('/{attachment}', [\App\Http\Controllers\AttachmentController::class, 'destroy'])->name('destroy');
        });
        
        // ==================== REPORTS & ANALYTICS ====================
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'tenantReports'])->name('index');
            Route::get('/drafts', [ReportController::class, 'draftAnalytics'])->name('drafts');
            Route::get('/users', [ReportController::class, 'userActivity'])->name('users');
            Route::get('/products', [ReportController::class, 'productAnalytics'])->name('products');
            Route::get('/export', [ReportController::class, 'exportReport'])->name('export');
        });
        
        // ==================== SUBSCRIPTION MANAGEMENT ====================
        Route::prefix('subscription')->name('subscription.')->middleware(['role:tenant_admin'])->group(function () {
            Route::get('/', [TenantAdminController::class, 'subscription'])->name('index');
            Route::get('/upgrade', [TenantAdminController::class, 'upgradePlans'])->name('upgrade');
            Route::post('/change-plan', [TenantAdminController::class, 'changePlan'])->name('change');
            Route::get('/invoices', [TenantAdminController::class, 'invoices'])->name('invoices');
            Route::get('/invoice/{id}', [TenantAdminController::class, 'downloadInvoice'])->name('invoice.download');
        });
        
        // ==================== API TOKENS (For React Frontend) ====================
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/drafts', [DraftController::class, 'apiIndex'])->name('drafts.index');
            Route::post('/drafts', [DraftController::class, 'store'])->name('drafts.store');
            Route::put('/drafts/{draft}', [DraftController::class, 'update'])->name('drafts.update');
            
            Route::get('/products', [\App\Http\Controllers\Api\VisualizerController::class, 'getProducts'])->name('visualizer.products.index');
            Route::get('/products/{product}', [\App\Http\Controllers\Api\VisualizerController::class, 'getProduct'])->name('visualizer.product.show');
            Route::get('/attachments', [\App\Http\Controllers\Api\VisualizerController::class, 'getAttachments'])->name('visualizer.attachments.index');
            Route::post('/session', [\App\Http\Controllers\Api\VisualizerController::class, 'createSession'])->name('visualizer.session.create');
            
            Route::get('/settings', [TenantAdminController::class, 'apiSettings'])->name('settings');
        });
        
        // ==================== BUSINESS MODULES ====================
        Route::prefix('pricing')->name('pricing.')->group(function () {
            Route::get('/', [\App\Http\Controllers\PricingController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\PricingController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\PricingController::class, 'store'])->name('store');
            Route::post('/finish', [\App\Http\Controllers\PricingController::class, 'storeFinish'])->name('finish.store');
        });

        Route::prefix('sundries')->name('sundries.')->group(function () {
            Route::get('/', [\App\Http\Controllers\SundryController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\SundryController::class, 'store'])->name('store');
        });

        Route::prefix('integrations')->name('integrations.')->group(function () {
            Route::get('/', [\App\Http\Controllers\IntegrationController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\IntegrationController::class, 'store'])->name('store');
        });

        // ==================== DOCUMENT GENERATION ====================
        Route::prefix('documents')->name('documents.')->group(function () {
            Route::post('/generate/{draft}/{type}', [\App\Http\Controllers\DocumentController::class, 'generate'])->name('generate');
            Route::get('/download/{document}', [\App\Http\Controllers\DocumentController::class, 'download'])->name('download');
        });

        // ==================== PROFILE MANAGEMENT ====================
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [UserController::class, 'profile'])->name('index');
            Route::put('/', [UserController::class, 'updateProfile'])->name('update');
            Route::put('/password', [UserController::class, 'updatePassword'])->name('password');
            Route::get('/sessions', [UserController::class, 'sessions'])->name('sessions');
            Route::delete('/sessions/{session}', [UserController::class, 'destroySession'])->name('session.destroy');
        });
    });
    
    // ==================== WEBHOOKS (For External Services) ====================
    Route::prefix('webhooks')->name('webhooks.')->group(function () {
        Route::post('/payment', [TenantAdminController::class, 'paymentWebhook'])->name('payment');
        Route::post('/cad-integration', [DraftController::class, 'cadWebhook'])->name('cad');
    });
});

// ==================== PUBLIC ROUTES (No Auth Required) ====================
Route::redirect('/', '/login');

Route::get('/health', function () {
    return response()->json(['status' => 'healthy', 'timestamp' => now()]);
});

Route::get('/tenant/{tenant}/public-draft/{token}', [DraftController::class, 'publicShare'])->name('public.draft');

// ==================== FALLBACK ROUTE ====================
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});