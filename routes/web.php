<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\RegisterController;


// Home Page //
route::get('/', [HomeController::class, 'index'])->name('index');

//** User Autentication**/
// User Login //
Route::get('/user-login', [LoginController::class, 'login'])->name('user-login');
Route::post('/user-login', [LoginController::class, 'loginStore']);

// User Register //
Route::get('/user-register', [RegisterController::class, 'register'])->name('user-register');
Route::post('/user-register', [RegisterController::class, 'registerStore']);

// User Forgot Password //
Route::get('/forget-password', [RegisterController::class, 'forget_password'])->name('forget-password');
Route::post('/user-forget-password-submit', [RegisterController::class, 'forgetPasswordSubmit'])->name('forgetPasswordSubmit');
Route::get('/reset_password', [RegisterController::class, 'updatePasswordPage']);
Route::post('/update-password', [RegisterController::class, 'updatePasswordSubmit']);

// User Logout //
Route::get('/user-logout', [LoginController::class, 'logOut'])->name('user-logout');


Route::middleware(['auth'])->group(function () {

    // Notes //
    Route::get('note/index', [NoteController::class, 'index'])->name('note-index');
    Route::get('note/create', [NoteController::class, 'create'])->name('note-create');
    Route::post('note/store', [NoteController::class, 'store'])->name('note-store');
    Route::get('note/edit/{id}', [NoteController::class, 'edit'])->name('note-edit');
    Route::delete('note/destroy/{id}', [NoteController::class, 'destroy'])->name('note-destroy');
    Route::post('note/update/{id}', [NoteController::class, 'update'])->name('note-update');
});
