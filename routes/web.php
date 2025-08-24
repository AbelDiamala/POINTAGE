<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PointeurController;

Route::get('/', function () {
    return view('welcome');
});


//Route::get('/pointeur', function () { return view('pointage.pointeur'); });





// Page de pointage
Route::get('/pointeur', [PointeurController::class, 'index'])->name('pointeur.index');

// Réception des codes (QR ou RFID)
Route::post('/pointeur', [PointeurController::class, 'store'])->name('pointeur.store');

Route::get('/verifier-qr', [PointeurController::class, 'verifierQR'])->name('verifier.qr');
