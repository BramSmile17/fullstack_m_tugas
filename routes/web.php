<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/welcome',[WelcomeController::class, 'index']);
Route::get('/createUser',[WelcomeController::class, 'createUser'])->name('createUser');
Route::post('/createUser/store', [WelcomeController::class, 'createUserProses'])->name('createStore');


Route::middleware('isLogin')->group(function(){
    // LOGIN
    Route::get('/login',[AuthController::class, 'login'])->name('login');
    Route::post('/login',[AuthController::class, 'loginProses'])->name('loginProses');
});


// LOGOUT
Route::get('/logout',[AuthController::class, 'logout'])->name('logout');
// Route::post('/logout',[AuthController::class, 'loginProses'])->name('loginProses');


Route::middleware('checkLogin')->group(function(){

    // DASHBOARD
    Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');

    Route::get('/tugas',[TugasController::class, 'index'])->name('tugas');
    Route::get('/tugas/pdf',[TugasController::class, 'pdf'])->name('tugasPdf');
    Route::delete('/tugas/destroy/{id}',[TugasController::class, 'destroy'])->name('tugasDestroy');

    Route::middleware('isAdmin')->group(function(){

        // USER
        Route::get('/user',[UserController::class, 'index'])->name('user');
        Route::get('/user/create',[UserController::class, 'create'])->name('userCreate');
        Route::post('/user/store',[UserController::class, 'store'])->name('userStore');
        Route::get('/user/edit/{id}',[UserController::class, 'edit'])->name('userEdit');
        Route::post('/user/update/{id}',[UserController::class, 'update'])->name('userUpdate');
        Route::delete('/user/destroy/{id}',[UserController::class, 'destroy'])->name('userDestroy');
        Route::get('/user/excel',[UserController::class, 'excel'])->name('userExcel');
        Route::get('/user/pdf',[UserController::class, 'pdf'])->name('userPdf');

        // TUGAS
        Route::get('/tugas/create',[TugasController::class, 'create'])->name('tugasCreate');
        Route::post('/tugas/store',[TugasController::class, 'store'])->name('tugasStore');
        Route::get('/tugas/edit/{id}',[TugasController::class, 'edit'])->name('tugasEdit');
        Route::post('/tugas/update/{id}',[TugasController::class, 'update'])->name('tugasUpdate');
        Route::get('/tugas/excel',[TugasController::class, 'excel'])->name('tugasExcel');
        
    }); 

});




// // DASHBOARD
//     Route::get('/dashboardtest',[DashboardController::class, 'index'])->name('dashboard');
// // USER
// Route::get('/usertest',[UserController::class, 'index'])->name('user');
// // TUGAS
// Route::get('/tugastest',[TugasController::class, 'index'])->name('tugas');
