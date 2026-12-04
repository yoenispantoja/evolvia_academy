<?php

use App\Http\Controllers\SwitchAccountController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');
Route::post('/switch-account', SwitchAccountController::class)->name('academy.switch-account');

// Friendly entry points; authorization remains on the canonical Filament pages.
foreach (['/user', '/users', '/admin/user'] as $path) {
    Route::redirect($path, '/admin/users');
}
