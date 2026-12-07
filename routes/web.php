<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('contacts', ContactController::class)
    ->only(['index', 'create', 'show'])
    ->parameters(['contacts' => 'id']);

Route::apiResource('companies', CompanyController::class)
    ->only(['index', 'show'])
    ->parameters(['companies' => 'id']);