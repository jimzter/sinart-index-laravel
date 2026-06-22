<?php

use App\Http\Controllers\Admin\NoteInfoStripController;
use App\Http\Controllers\Admin\NoteController;
use App\Http\Controllers\Admin\NoteNameStripController;
use App\Http\Controllers\Admin\ScriptBlockController;
use App\Http\Controllers\Admin\ScriptController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Periodista\NoteInfoStripController as PeriodistaNoteInfoStripController;
use App\Http\Controllers\Periodista\NoteNameStripController as PeriodistaNoteNameStripController;
use App\Http\Controllers\Periodista\NoteController as PeriodistaNoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'editor' => redirect()->route('editor.dashboard'),
        default => redirect()->route('periodista.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'role:admin'])->name('admin.dashboard');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });

Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('notes', NoteController::class)->except('show');
        Route::get('scripts/workspace', [ScriptController::class, 'workspace'])->name('scripts.workspace');
        Route::resource('scripts', ScriptController::class)->except('show');
        Route::post('script-blocks', [ScriptBlockController::class, 'store'])->name('script-blocks.store');
        Route::post('notes/{note}/name-strips', [NoteNameStripController::class, 'store'])->name('notes.name-strips.store');
        Route::post('name-strips/reorder', [NoteNameStripController::class, 'reorder'])->name('name-strips.reorder');
        Route::put('name-strips/{strip}', [NoteNameStripController::class, 'update'])->name('name-strips.update');
        Route::delete('name-strips/{strip}', [NoteNameStripController::class, 'destroy'])->name('name-strips.destroy');
        Route::post('notes/{note}/info-strips', [NoteInfoStripController::class, 'store'])->name('notes.info-strips.store');
        Route::post('info-strips/reorder', [NoteInfoStripController::class, 'reorder'])->name('info-strips.reorder');
        Route::put('info-strips/{strip}', [NoteInfoStripController::class, 'update'])->name('info-strips.update');
        Route::delete('info-strips/{strip}', [NoteInfoStripController::class, 'destroy'])->name('info-strips.destroy');
    });

Route::get('/editor/dashboard', function () {
    return view('editor.dashboard');
})->middleware(['auth', 'role:editor'])->name('editor.dashboard');

Route::get('/periodista/dashboard', function () {
    return view('periodista.dashboard');
})->middleware(['auth', 'role:periodista'])->name('periodista.dashboard');

Route::middleware(['auth', 'role:periodista'])
    ->prefix('periodista')
    ->name('periodista.')
    ->group(function () {
        Route::get('notes', [PeriodistaNoteController::class, 'index'])->name('notes.index');
        Route::get('notes/{note}/edit', [PeriodistaNoteController::class, 'edit'])->name('notes.edit');
        Route::put('notes/{note}', [PeriodistaNoteController::class, 'update'])->name('notes.update');
        Route::post('notes/{note}/name-strips', [PeriodistaNoteNameStripController::class, 'store'])->name('notes.name-strips.store');
        Route::post('name-strips/reorder', [PeriodistaNoteNameStripController::class, 'reorder'])->name('name-strips.reorder');
        Route::put('name-strips/{strip}', [PeriodistaNoteNameStripController::class, 'update'])->name('name-strips.update');
        Route::delete('name-strips/{strip}', [PeriodistaNoteNameStripController::class, 'destroy'])->name('name-strips.destroy');
        Route::post('notes/{note}/info-strips', [PeriodistaNoteInfoStripController::class, 'store'])->name('notes.info-strips.store');
        Route::post('info-strips/reorder', [PeriodistaNoteInfoStripController::class, 'reorder'])->name('info-strips.reorder');
        Route::put('info-strips/{strip}', [PeriodistaNoteInfoStripController::class, 'update'])->name('info-strips.update');
        Route::delete('info-strips/{strip}', [PeriodistaNoteInfoStripController::class, 'destroy'])->name('info-strips.destroy');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
