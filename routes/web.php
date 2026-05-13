<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/contatti', [PageController::class, 'contacts'])->name('contacts');

Route::post('/contatti/invia', [PageController::class, 'sendMail'])->name('contacts.send');
