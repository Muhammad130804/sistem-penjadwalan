<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| ROUTE NON-SENSITIF (Tidak Perlu Login)
|--------------------------------------------------------------------------
*/

// Welcome/Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| ROUTE SENSITIF (Perlu Login) - MIDDLEWARE AUTH GROUP
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Jadwal Custom Routes - HARUS DI ATAS Route::resource()
    // Karena route spesifik harus didefinisikan sebelum route dengan parameter dinamis
    Route::get('/jadwal/export', [JadwalController::class, 'export'])->name('jadwal.export');
    Route::get('/jadwal/dosen/{dosen_id}', [JadwalController::class, 'filterByDosen'])->name('jadwal.filterByDosen');
    Route::get('/jadwal/ruang/{ruang_id}', [JadwalController::class, 'filterByRuang'])->name('jadwal.filterByRuang');

    // Jadwal CRUD Routes - Resource Controller
    // Ini akan generate route: index, create, store, show, edit, update, destroy
    Route::resource('jadwal', JadwalController::class);

});
