<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController, PageController, ContactController};
use App\Http\Controllers\Admin\{
    DashboardController, ProgramController, MentorController, TestimonialController,
    PartnerController, ImpactStatController, TeamMemberController, PostController,
    ContactMessageController, SettingController
};

// PUBLIC
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/programs', [PageController::class, 'programs'])->name('programs');
Route::get('/programs/{program:slug}', [PageController::class, 'programShow'])->name('programs.show');
Route::get('/mentors', [PageController::class, 'mentors'])->name('mentors');
Route::get('/impact', [PageController::class, 'impact'])->name('impact');
Route::get('/partners', [PageController::class, 'partners'])->name('partners');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{post:slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// AUTH
require __DIR__.'/auth.php';

// ADMIN
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('programs', ProgramController::class);
    Route::resource('mentors', MentorController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('partners', PartnerController::class);
    Route::resource('impact', ImpactStatController::class);
    Route::resource('team', TeamMemberController::class);
    Route::resource('posts', PostController::class);
    Route::resource('messages', ContactMessageController::class)->only(['index','show','destroy']);
    Route::post('messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
    Route::get('settings', [SettingController::class, 'index'])->name('settings');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});