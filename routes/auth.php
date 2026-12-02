<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

// Route::middleware('guest')->group(function () {
//     //Route::get('register', [RegisteredUserController::class, 'create'])
//     //            ->name('register');

//     //Route::post('register', [RegisteredUserController::class, 'store']);

//     Route::get('/', [AuthenticatedSessionController::class, 'create'])
//         ->name('login');

//     Route::post('/', [AuthenticatedSessionController::class, 'store'])
//         ->middleware(['throttle:10,10']); // 10 intentos cada 10 minutos


//     //Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
//     //            ->name('password.request');

//     //Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
//     //            ->name('password.email');

//     //Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
//     //            ->name('password.reset');

//     //Route::post('reset-password', [NewPasswordController::class, 'store'])
//     //            ->name('password.update');

//     Route::get('refresh-captcha', [AuthenticatedSessionController::class, 'refreshCaptcha'])
//         ->name('refresh.captcha');


// });

// Route::middleware('auth')->group(function () {
//     //    Route::get('verify-email', [EmailVerificationPromptController::class, '__invoke'])
//     //                ->name('verification.notice');
//     //
//     //    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
//     //                ->middleware(['signed', 'throttle:6,1'])
//     //                ->name('verification.verify');
//     //
//     //    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
//     //                ->middleware('throttle:6,1')
//     //                ->name('verification.send');
//     //
//     //    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
//     //                ->name('password.confirm');
//     //
//     //    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

//     Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
//         ->name('logout');
// });


Route::middleware('guest')->group(function () {

    Route::get('/', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/', [AuthenticatedSessionController::class, 'store'])
        ->middleware(['throttle:10,10']);

});

Route::middleware('auth')->group(function () {

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

});

//S E M I N U E V O S    C L I E N T E S
    Route::get('/busqueda-unidades', [ App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class,'busquedaseminuevos'])->name('busquedaseminuevos');

    Route::get('/unidad-venta/{id}', [ App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class,'unidadventa'])->name('unidadventa');

Route::get('/prueba-correo', function () {

    Mail::raw('Este es un correo de prueba desde Laravel', function ($message) {
        $message->to('destinatario@gmail.com')
                ->subject('Prueba de envío SIAF');
    });

    return 'Correo enviado correctamente';
});