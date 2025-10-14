<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/tiket', [TicketController::class, 'form'])->name('tiket.form');
Route::post('/tiket', [TicketController::class, 'proses'])->name('tiket.proses');
