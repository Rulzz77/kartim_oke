<?php

use App\Http\Controllers\PortalPageController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', [PortalPageController::class, 'authenticatedUser']);
