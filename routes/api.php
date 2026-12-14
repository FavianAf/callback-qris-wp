<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CallbackQrisController;

Route::prefix('v1.0/qr')->post('/qr-mpm-notify', CallbackQrisController::class)->middleware('snap.signature');
