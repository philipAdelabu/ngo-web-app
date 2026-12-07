<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PublicController, FormController, AdminContentController, AdminSystemController};

// ==========================================
// PUBLIC CMS PAGES
// ==========================================
Route::get('/', [PublicController::class, 'home'])->name('home');

$dynamicPages = [
    'about'        => 'about',
    'mission'      => 'mission',
    'how-it-works' => 'how-it-works',
    'impact'       => 'impact',
    'financials'   => 'financials',
    'leadership'   => 'leadership',
    'news'         => 'news',
    'resources'    => 'resources',
    'media'        => 'media',
    'faqs'         => 'faqs',
];
foreach ($dynamicPages as $uri => $name) {
    Route::get("/{$uri}", [PublicController::class, 'page'])
        ->defaults('slug', $uri)
        ->name($name);
}

// Contact
Route::get('/contact', [PublicController::class, 'contactPage'])->name('contact');
Route::post('/contact', [FormController::class, 'submitContact'])->name('contact.store');

// Donate
Route::get('/donate', [PublicController::class, 'donatePage'])->name('donate');
Route::post('/donate', [FormController::class, 'submitDonation'])->name('donate.submit');
Route::get('/donate/thank-you/{reference}', [PublicController::class, 'donateThankYou'])->name('donate.thank-you');

// Application Forms
$appRoutes = [
    'apply-mentorship',
    'become-mentor',
    'corporate-partnership',
    'youth-partnership',
    'join-commitment',
    'commitment',
];
foreach ($appRoutes as $slug) {
    Route::get("/{$slug}", [FormController::class, 'showApplicationForm'])
        ->defaults('slug', $slug)->name($slug);
    Route::post("/{$slug}", [FormController::class, 'submitApplication'])
        ->defaults('slug', $slug)->name("$slug.submit");
}

// Event detail (if needed)
Route::get('/news/{event:slug}', [PublicController::class, 'eventShow'])->name('events.show');

require __DIR__.'/auth.php';

// ==========================================
// ADMIN
// ==========================================
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminSystemController::class, 'dashboard'])->name('dashboard');

    // Messages & Applications
    Route::get('/messages', [AdminSystemController::class, 'messages'])->name('messages.index');
    Route::get('/applications', [AdminSystemController::class, 'applications'])->name('applications.index');
    Route::put('/applications/{application}', [AdminSystemController::class, 'updateApplicationStatus'])->name('applications.update');

    // Pages Builder
    Route::get('/pages', [AdminSystemController::class, 'pages'])->name('pages.index');
    Route::get('/pages/{page}/edit', [AdminSystemController::class, 'editPage'])->name('pages.edit');
    Route::put('/pages/{page}', [AdminSystemController::class, 'updatePage'])->name('pages.update');
    Route::post('/pages/{page}/sections', [AdminSystemController::class, 'storePageSection'])->name('pages.sections.store');
    Route::delete('/pages/{page}/sections/{section}', [AdminSystemController::class, 'destroyPageSection'])->name('pages.sections.destroy');

    // Generic content (Programs, Mentors, FAQs, Events, ...)
    Route::get('/content/{resource}', [AdminContentController::class, 'index'])->name('content.index');
    Route::get('/content/{resource}/create', [AdminContentController::class, 'create'])->name('content.create');
    Route::get('/content/{resource}/{id}/edit', [AdminContentController::class, 'edit'])->name('content.edit');
    Route::post('/content/{resource}', [AdminContentController::class, 'store'])->name('content.store');
    Route::put('/content/{resource}/{id}', [AdminContentController::class, 'update'])->name('content.update');
    Route::delete('/content/{resource}/{id}', [AdminContentController::class, 'destroy'])->name('content.destroy');
});