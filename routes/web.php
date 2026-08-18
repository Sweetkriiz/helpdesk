<?php

use App\Http\Controllers\SupportRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SupportRequestController::class, 'index'])
    ->name('requests.index');

Route::resource('requests', SupportRequestController::class)
    ->except(['index', 'show'])
    ->parameters([
        'requests' => 'supportRequest',
    ]);
