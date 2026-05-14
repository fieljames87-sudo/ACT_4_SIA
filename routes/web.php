<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;

Route::get('/instrument-form', [FormController::class, 'create']);
Route::post('/instrument-form', [FormController::class, 'store']
);
