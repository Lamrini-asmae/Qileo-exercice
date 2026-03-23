<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BeneficiaryController;

Route::post('/beneficiaries', [BeneficiaryController::class, 'store']);