<?php

use App\Http\Controllers\Api\CharityProjectController;
use App\Http\Controllers\Api\DonationController;
use Illuminate\Support\Facades\Route;

// Метод 1: Получение списка проектов благотворительности (публичный API)
Route::get('/charity-projects', [CharityProjectController::class, 'index']);

// Метод 2: Получение одного проекта благотворительности по SLUG (публичный API)
Route::get('/charity-projects/{slug}', [CharityProjectController::class, 'show']);

// Метод 3: Пожертвовать
Route::post('/donate', [DonationController::class, 'donate']);

