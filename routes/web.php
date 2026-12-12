<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\AccountController;

Route::get('/', function () {
    return view('signin');
});

Route::get('signin', function () {
    return view('signin');
})->name('view_signin');

Route::get('signup', function () {
    return view('signup');
})->name('view_signup');

Route::get('formentry', function () {
    return view('formentry');
})->name('view_formentry');

Route::post('authenticate', [UserController::class, 'connect'])->name('user_authenticate');
Route::post('adduser', [UserController::class, 'create'])->name('user_adduser');

Route::middleware(['auth.myuser', 'random.poem'])->prefix('admin')->group(function () {

    Route::get('account', function () {
        return view('account');
    })->name('view_account');

    Route::get('formpassword', function () {
        return view('formpassword');
    })->name('view_formpassword');

    Route::post('changepassword', [UserController::class, 'updatePassword'])->name('user_changepassword');
    Route::post('deleteuser', [UserController::class, 'delete'])->name('user_deleteuser');
    Route::post('signout', [UserController::class, 'disconnect'])->name('user_signout');

    Route::post('addentry', [EntryController::class, 'add'])->name('user_addentry');
    Route::post('showentry', [EntryController::class, 'show'])->name('user_showentry');
});