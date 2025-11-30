<?php

use App\Http\Controllers\ContactMailController;
use Illuminate\Support\Facades\Route;


Route::post('sentMail', [ContactMailController::class, 'sendMailContact']);

