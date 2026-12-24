<?php
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

/* Public */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/work', [WorkController::class, 'index'])->name('work');
Route::get('/work/{slug}', [WorkController::class, 'show'])->name('project.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/audit', [AuditController::class, 'index'])->name('audit');
Route::get('/search', SearchController::class)->name('search');
Route::get('/cv', fn () => view('cv'))->name('cv');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

/* Public forms (honeypot + rate limited in controllers/routes) */
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
    Route::post('/quote', [LeadController::class, 'quote'])->name('quote.store');
    Route::post('/book-call', [LeadController::class, 'booking'])->name('booking.store');
    Route::post('/newsletter', [LeadController::class, 'newsletter'])->name('newsletter.store');
    Route::post('/lead-magnet', [LeadController::class, 'leadMagnet'])->name('lead-magnet.store');
    Route::post('/audit', [AuditController::class, 'store'])->name('audit.store');
});
Route::post('/chatbot', ChatbotController::class)->middleware('throttle:30,1')->name('chatbot');

/* Client portal */
Route::get('/portal/login', [PortalController::class, 'login'])->name('portal.login');
Route::post('/portal/login', [PortalController::class, 'authenticate'])
    ->middleware('throttle:5,1')->name('portal.login.store');
Route::middleware('portal')->group(function () {
    Route::get('/portal', [PortalController::class, 'dashboard'])->name('portal.dashboard');
    Route::post('/portal/message', [PortalController::class, 'message'])
        ->middleware('throttle:20,1')->name('portal.message');
    Route::post('/portal/logout', [PortalController::class, 'logout'])->name('portal.logout');
});

/* Admin */
Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'authenticate'])
    ->middleware('throttle:5,1')->name('admin.login.store');
Route::middleware('admin')->group(function () {
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::get('/admin', DashboardController::class)->name('admin.dashboard');

    Route::get('/admin/messages', [InboxController::class, 'messages'])->name('admin.messages');
    Route::post('/admin/messages/{message}/read', [InboxController::class, 'markMessageRead'])->name('admin.messages.read');
    Route::get('/admin/leads', [InboxController::class, 'leads'])->name('admin.leads');
    Route::post('/admin/leads/{lead}/read', [InboxController::class, 'markLeadRead'])->name('admin.leads.read');

    Route::get('/admin/media', [MediaController::class, 'index'])->name('admin.media');
    Route::post('/admin/media', [MediaController::class, 'store'])->name('admin.media.store');
    Route::delete('/admin/media/{media}', [MediaController::class, 'destroy'])->name('admin.media.destroy');

    // Admin-only (editor blocked): settings, backup. Users resource is also admin-only in the controller.
    Route::middleware('admin:full')->group(function () {
        Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');
        Route::post('/admin/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
        Route::get('/admin/backup', BackupController::class)->name('admin.backup');
    });

    // Generic CRUD (keep last so specific admin routes win)
    $resources = 'projects|blog|services|pricing|testimonials|faqs|chatbot-answers|users|clients';
    Route::get('/admin/{resource}', [ResourceController::class, 'index'])
        ->where('resource', $resources)->name('admin.index');
    Route::get('/admin/{resource}/create', [ResourceController::class, 'create'])
        ->where('resource', $resources)->name('admin.create');
    Route::post('/admin/{resource}', [ResourceController::class, 'store'])
        ->where('resource', $resources)->name('admin.store');
    Route::get('/admin/{resource}/{id}/edit', [ResourceController::class, 'edit'])
        ->where('resource', $resources)->whereNumber('id')->name('admin.edit');
    Route::put('/admin/{resource}/{id}', [ResourceController::class, 'update'])
        ->where('resource', $resources)->whereNumber('id')->name('admin.update');
    Route::delete('/admin/{resource}/{id}', [ResourceController::class, 'destroy'])
        ->where('resource', $resources)->whereNumber('id')->name('admin.destroy');
});
