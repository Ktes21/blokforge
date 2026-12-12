<?php

use BlokForge\Blocks\Editor\EditorController;
use BlokForge\Blocks\Media\MediaController;
use BlokForge\Blocks\Preview\PreviewController;
use Illuminate\Support\Facades\Route;

// Editor routes are served by the package under a configurable prefix.
// Admin views behind these routes are package views and are not published.
Route::prefix(config('constructor.admin.prefix', 'admin/constructor'))
    ->middleware(config('constructor.admin.middleware', ['web', 'auth']))
    ->name('blokforge.')
    ->group(function () {
        Route::get('{carrier}/{id}/blocks', [EditorController::class, 'edit'])->name('editor');
        Route::post('{carrier}/{id}/blocks', [EditorController::class, 'update'])->name('editor.update');
        Route::post('preview', [PreviewController::class, 'show'])->name('preview');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
    });
