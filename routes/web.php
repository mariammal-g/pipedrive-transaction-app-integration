<?php

use App\Http\Controllers\StripePanelController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/panel', [StripePanelController::class, 'show']);
Route::get('/oauth/callback', [StripePanelController::class, 'handleCallback']);
Route::get('/pipedrive/success', function () {
    return view('pipedrive-success');
});