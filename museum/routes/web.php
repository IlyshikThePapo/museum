<?php
use Illuminate\Support\Facades\URL;

if (request()->getHost() !== 'museum.local') {
    URL::forceRootUrl('http://' . request()->getHost());
}

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VeteranController;
use App\Http\Controllers\Admin\VeteranModerationController;
use App\Http\Controllers\Admin\ExhibitAdminController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/map', [MapController::class, 'index'])->name('map');

// ==================== ПУБЛИЧНЫЕ МАРШРУТЫ ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Экспонаты
Route::get('/exhibits', [HomeController::class, 'exhibits'])->name('exhibits.index');
Route::get('/exhibits/{slug}', [HomeController::class, 'exhibit'])->name('exhibits.show');

// ==================== ВЕТЕРАНЫ ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/veteran/add', [VeteranController::class, 'create'])->name('veteran.create');
    Route::post('/veteran/add', [VeteranController::class, 'store'])->name('veteran.store');
    Route::get('/my-veterans', [VeteranController::class, 'myVeterans'])->name('my.veterans');
    Route::get('/veteran/{id}/edit', [VeteranController::class, 'edit'])->name('veteran.edit');
    Route::put('/veteran/{id}', [VeteranController::class, 'update'])->name('veteran.update');
});

Route::get('/immortal-regiment', [HomeController::class, 'veterans'])->name('veterans.index');
Route::get('/veteran/{id}', [HomeController::class, 'veteran'])->name('veterans.show');

// ==================== КОММЕНТАРИИ ====================
Route::middleware(['auth'])->group(function () {
    Route::post('/exhibits/{id}/comment', [CommentController::class, 'store'])->name('comments.store');
});

// ==================== СТАТИЧЕСКИЕ СТРАНИЦЫ ====================
Route::view('/news', 'news');
Route::view('/news-detail', 'news-detail');
Route::view('/quiz', 'quiz');
Route::view('/letter', 'letter');
Route::view('/about', 'about');
Route::view('/404', '404');

// ==================== ЛИЧНЫЙ КАБИНЕТ ====================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================== АДМИН-ПАНЕЛЬ ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/exhibits', [ExhibitAdminController::class, 'index'])->name('exhibits.index');
    Route::get('/exhibits/create', [ExhibitAdminController::class, 'create'])->name('exhibits.create');
    Route::post('/exhibits', [ExhibitAdminController::class, 'store'])->name('exhibits.store');
    Route::get('/exhibits/{id}/edit', [ExhibitAdminController::class, 'edit'])->name('exhibits.edit');
    Route::put('/exhibits/{id}', [ExhibitAdminController::class, 'update'])->name('exhibits.update');
    Route::delete('/exhibits/{id}', [ExhibitAdminController::class, 'destroy'])->name('exhibits.destroy');
    
    Route::get('/veterans/pending', [VeteranModerationController::class, 'pending'])->name('veterans.pending');
    Route::get('/veterans/approved', [VeteranModerationController::class, 'approved'])->name('veterans.approved');
    Route::get('/veterans/rejected', [VeteranModerationController::class, 'rejected'])->name('veterans.rejected');
    Route::post('/veterans/{id}/approve', [VeteranModerationController::class, 'approve'])->name('veterans.approve');
    Route::post('/veterans/{id}/reject', [VeteranModerationController::class, 'reject'])->name('veterans.reject');
    Route::delete('/veterans/{id}', [VeteranModerationController::class, 'destroy'])->name('veterans.destroy');
    
    Route::get('/veterans', [AdminController::class, 'veterans'])->name('veterans');
    Route::post('/veterans/{id}/approve', [AdminController::class, 'approveVeteran'])->name('veterans.approve');
    Route::post('/veterans/{id}/reject', [AdminController::class, 'rejectVeteran'])->name('veterans.reject');
    Route::delete('/veterans/{id}', [AdminController::class, 'destroyVeteran'])->name('veterans.destroy');
    Route::get('/veterans/{id}/edit', [AdminController::class, 'editVeteran'])->name('veterans.edit');
    Route::put('/veterans/{id}', [AdminController::class, 'updateVeteran'])->name('veterans.update');
    
    Route::resource('/battles', \App\Http\Controllers\Admin\BattleController::class);
    
    Route::get('/comments', [AdminController::class, 'comments'])->name('comments');
    Route::post('/comments/{id}/approve', [AdminController::class, 'approveComment'])->name('comments.approve');
    Route::post('/comments/{id}/reject', [AdminController::class, 'rejectComment'])->name('comments.reject');
});

require __DIR__.'/auth.php';