<?php

use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdopterController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShelterAdoptionController;
use App\Http\Controllers\ShelterController;
use App\Http\Controllers\ShelterHealthController;
use App\Http\Controllers\ShelterPetController;
use App\Http\Controllers\ShelterScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/hewan', [PetController::class, 'index'])->name('pets.index');
Route::get('/hewan/{pet}', [PetController::class, 'show'])->name('pets.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdopterController::class, 'dashboard'])->name('dashboard');
    Route::get('/adopsi/ajukan', [AdoptionController::class, 'create'])->name('adoptions.create');
    Route::post('/adopsi', [AdoptionController::class, 'store'])->name('adoptions.store');
    Route::get('/adopsi/{adoptionRequest}', [AdoptionController::class, 'show'])->name('adoptions.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/pengaturan', [ProfileController::class, 'settings'])->name('settings.edit');
    Route::put('/pengaturan', [ProfileController::class, 'updatePassword'])->name('settings.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/accounts', [AdminAccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/create', [AdminAccountController::class, 'create'])->name('accounts.create');
    Route::post('/accounts', [AdminAccountController::class, 'store'])->name('accounts.store');
    Route::get('/accounts/{user}/edit', [AdminAccountController::class, 'edit'])->name('accounts.edit');
    Route::put('/accounts/{user}', [AdminAccountController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{user}', [AdminAccountController::class, 'destroy'])->name('accounts.destroy');

    Route::get('/permohonan', [AdminController::class, 'requests'])->name('requests.index');
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports.index');

    Route::resource('categories', CategoryController::class)->except('show');
});

Route::middleware(['auth', 'role:shelter'])->prefix('shelter')->name('shelter.')->group(function () {
    Route::get('/', [ShelterController::class, 'dashboard'])->name('dashboard');

    Route::get('/hewan', [ShelterPetController::class, 'index'])->name('pets.index');
    Route::get('/hewan/create', [ShelterPetController::class, 'create'])->name('pets.create');
    Route::post('/hewan', [ShelterPetController::class, 'store'])->name('pets.store');
    Route::get('/hewan/{pet}/edit', [ShelterPetController::class, 'edit'])->name('pets.edit');
    Route::put('/hewan/{pet}', [ShelterPetController::class, 'update'])->name('pets.update');
    Route::delete('/hewan/{pet}', [ShelterPetController::class, 'destroy'])->name('pets.destroy');

    Route::get('/permohonan', [ShelterAdoptionController::class, 'index'])->name('requests.index');
    Route::post('/permohonan/{adoptionRequest}/setujui', [ShelterAdoptionController::class, 'approve'])->name('approve');
    Route::post('/permohonan/{adoptionRequest}/tolak', [ShelterAdoptionController::class, 'reject'])->name('reject');
    Route::post('/permohonan/{adoptionRequest}/meet', [ShelterAdoptionController::class, 'meet'])->name('meet');
    Route::post('/permohonan/{adoptionRequest}/selesai', [ShelterAdoptionController::class, 'complete'])->name('complete');

    Route::get('/kesehatan', [ShelterHealthController::class, 'index'])->name('health.index');
    Route::post('/kesehatan', [ShelterHealthController::class, 'store'])->name('health.store');
    Route::delete('/kesehatan/{healthRecord}', [ShelterHealthController::class, 'destroy'])->name('health.destroy');

    Route::get('/jadwal', [ShelterScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/jadwal/{adoptionRequest}', [ShelterScheduleController::class, 'store'])->name('schedule.store');

    Route::get('/laporan', [ShelterController::class, 'reports'])->name('reports.index');
});
