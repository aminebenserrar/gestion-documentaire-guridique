<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/documents/{document}', [DocumentController::class, 'show'])
        ->whereNumber('document')
        ->name('documents.show');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
        ->whereNumber('document')
        ->name('documents.download');
    Route::get('/workspace/search', [WorkspaceController::class, 'search'])->name('workspace.search');
    Route::get('/workspace/notifications', [WorkspaceController::class, 'notifications'])->name('workspace.notifications');
});

// ---------------- Gestionnaire de Saisie ----------------
Route::middleware(['auth', 'role:Gestionnaire de Saisie|Administrateur'])
    ->prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/upload', [DocumentController::class, 'upload'])->name('upload');
        Route::get('/create', [DocumentController::class, 'create'])->name('create');
        Route::post('/', [DocumentController::class, 'store'])->name('store');
        Route::get('/{document}/edit', [DocumentController::class, 'edit'])
            ->whereNumber('document')->name('edit');
        Route::put('/{document}', [DocumentController::class, 'update'])
            ->whereNumber('document')->name('update');
        Route::delete('/{document}', [DocumentController::class, 'destroy'])
            ->whereNumber('document')->name('destroy');
    });

// ---------------- Responsable Juridique ----------------
Route::middleware(['auth', 'role:Responsable Juridique|Administrateur'])
    ->prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [ReviewController::class, 'index'])->name('index');
        Route::get('/calendar', [ReviewController::class, 'calendar'])->name('calendar');
        Route::get('/{document}/lab', [ReviewController::class, 'lab'])
            ->whereNumber('document')->name('lab');
        Route::post('/{document}/approve', [ReviewController::class, 'approve'])
            ->whereNumber('document')->name('approve');
        Route::post('/{document}/reject', [ReviewController::class, 'reject'])
            ->whereNumber('document')->name('reject');
    });

// ---------------- Archiviste ----------------
Route::middleware(['auth', 'role:Archiviste|Administrateur'])
    ->prefix('archives')->name('archives.')->group(function () {
        Route::get('/', [ArchiveController::class, 'index'])->name('index');
        Route::get('/vault', [ArchiveController::class, 'vault'])->name('vault');
        Route::get('/retention', [ArchiveController::class, 'retention'])->name('retention');
        Route::post('/{document}', [ArchiveController::class, 'store'])
            ->whereNumber('document')->name('store');
    });

// ---------------- Auditeur ----------------
Route::middleware(['auth', 'role:Auditeur|Administrateur'])
    ->prefix('audit')->name('audit.')->group(function () {
        Route::get('/', [AuditController::class, 'index'])->name('index');
        Route::get('/security', [AuditController::class, 'security'])->name('security');
        Route::get('/reports', [AuditController::class, 'reports'])->name('reports');
        Route::get('/export', [AuditController::class, 'export'])->name('export');
    });

// ---------------- Client / Consultant ----------------
Route::middleware(['auth', 'role:Client|Administrateur'])
    ->prefix('client')->name('client.')->group(function () {
        Route::get('/documents', [ClientController::class, 'index'])->name('documents.index');
        Route::get('/timeline/{document?}', [ClientController::class, 'timeline'])
            ->whereNumber('document')->name('timeline');
    });

// ---------------- Administrateur ----------------
Route::middleware(['auth', 'role:Administrateur'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/command-center', [AdminUserController::class, 'commandCenter'])->name('command-center');
        Route::get('/explorer', [AdminUserController::class, 'explorer'])->name('explorer');
        Route::get('/explorer/export', [AdminUserController::class, 'exportExplorer'])->name('explorer.export');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    });

require __DIR__.'/auth.php';
