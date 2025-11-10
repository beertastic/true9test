<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\PayrollController;

Route::post('/payday_lookup', [PayrollController::class, 'payday_lookup']);
