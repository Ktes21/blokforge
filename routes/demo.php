<?php

use BlokForge\Blocks\Demo\DemoController;
use Illuminate\Support\Facades\Route;

Route::get(config('constructor.demo.route', 'blokforge-demo'), [DemoController::class, 'index'])
    ->middleware(['web'])
    ->name('blokforge.demo');
