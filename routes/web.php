<?php

use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ShelterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/hewan', [PetController::class, 'index'])->name('pets.index');
Route::get('/hewan/{pet}', [PetController::class, 'show'])->name('pets.show');

Route::get('/adopsi/ajukan', [AdoptionController::class, 'create'])->name('adoptions.create');
Route::post('/adopsi', [AdoptionController::class, 'store'])->name('adoptions.store');
Route::get('/adopsi/{adoptionRequest}', [AdoptionController::class, 'show'])->name('adoptions.show');

Route::get('/shelter', [ShelterController::class, 'dashboard'])->name('shelter.dashboard');
Route::post('/shelter/permohonan/{adoptionRequest}/setujui', [ShelterController::class, 'approve'])->name('shelter.approve');
Route::post('/shelter/permohonan/{adoptionRequest}/tolak', [ShelterController::class, 'reject'])->name('shelter.reject');

Route::resource('categories', CategoryController::class)->except('show');
