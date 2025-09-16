<?php

use App\Http\Controllers\AuthController;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get("/register", [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post("/register", [AuthController::class, 'register'])->name('register');

Route::get("/verify", [AuthController::class, 'showVerifyForm'])->name('verify.form');
Route::post("/verify", [AuthController::class, 'verify'])->name('verify.submit');

Route::get('/home', function () {

    return view('home');
})->middleware('auth')->name('home');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');

// Route::get('/test-mail', function () {
//     $name = "Test User";
//     $otp = "654321";

//     try {
//         Mail::to("test@example.com")->send(new SendOtpMail($otp, $name));
//         return $this->response->success("✅ Email sent! Check Mailtrap inbox.");
//     } catch (\Exception $e) {
//         return $this->response->error("❌ Error: " . $e->getMessage());
//     }
// });