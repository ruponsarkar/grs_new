<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminPanelController;
use App\Http\Controllers\IndexController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/search', [IndexController::class, 'search']);
// Route::post('/update-issues', [adminPanelController::class, 'updateIssues'])->name('update-issues');


// Moved to routes/web.php (POST /manuscript-status) behind the admin login.
// Route::post('/update-status', [adminPanelController::class, 'updateManuscript']);