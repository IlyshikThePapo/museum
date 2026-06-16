<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VeteranController;
use Illuminate\Support\Facades\Route;

// ==================== ПУБЛИЧНЫЕ МАРШРУТЫ ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Экспонаты
Route::get('/exhibits', [HomeController::class, 'exhibits'])->name('exhibits.index');
Route::get('/exhibits/{slug}', [HomeController::class, 'exhibit'])->name('exhibits.show');

// Бессмертный полк (просмотр)
Route::get('/immortal-regiment', [HomeController::class, 'veterans'])->name('veterans.index');
Route::get('/veteran/{id}', [HomeController::class, 'veteran'])->name('veterans.show');

// Статические страницы
Route::view('/news', 'news');
Route::view('/news-detail', 'news-detail');
Route::view('/quiz', 'quiz');
Route::view('/letter', 'letter');
Route::view('/about', 'about');
Route::view('/404', '404');

// ==================== АВТОРИЗОВАННЫЕ МАРШРУТЫ ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/veteran/add', [VeteranController::class, 'create'])->name('veteran.create');
    Route::post('/veteran/add', [VeteranController::class, 'store'])->name('veteran.store');
});

// ==================== ЛИЧНЫЙ КАБИНЕТ (BREEZE) ====================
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
    // Главная админки
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Управление экспонатами
    Route::get('/exhibits', [ExhibitAdminController::class, 'index'])->name('exhibits.index');
    Route::get('/exhibits/create', [ExhibitAdminController::class, 'create'])->name('exhibits.create');
    Route::post('/exhibits', [ExhibitAdminController::class, 'store'])->name('exhibits.store');
    Route::get('/exhibits/{id}/edit', [ExhibitAdminController::class, 'edit'])->name('exhibits.edit');
    Route::put('/exhibits/{id}', [ExhibitAdminController::class, 'update'])->name('exhibits.update');
    Route::delete('/exhibits/{id}', [ExhibitAdminController::class, 'destroy'])->name('exhibits.destroy');
    
    // Модерация ветеранов (новые маршруты)
    Route::get('/veterans/pending', [VeteranModerationController::class, 'pending'])->name('veterans.pending');
    Route::get('/veterans/approved', [VeteranModerationController::class, 'approved'])->name('veterans.approved');
    Route::get('/veterans/rejected', [VeteranModerationController::class, 'rejected'])->name('veterans.rejected');
    Route::post('/veterans/{id}/approve', [VeteranModerationController::class, 'approve'])->name('veterans.approve');
    Route::post('/veterans/{id}/reject', [VeteranModerationController::class, 'reject'])->name('veterans.reject');
    Route::delete('/veterans/{id}', [VeteranModerationController::class, 'destroy'])->name('veterans.destroy');
    
    // Управление ветеранами (старые маршруты для обратной совместимости)
    Route::get('/veterans', [AdminController::class, 'veterans'])->name('veterans');
    Route::post('/veterans/{id}/approve', [AdminController::class, 'approveVeteran'])->name('veterans.approve');
    Route::post('/veterans/{id}/reject', [AdminController::class, 'rejectVeteran'])->name('veterans.reject');
});
// ТЕСТОВЫЙ МАРШРУТ
Route::get('/test', function() {
    return 'Test OK';
});
require __DIR__.'/auth.php';