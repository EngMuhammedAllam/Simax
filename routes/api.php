<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('blogs' , [ApiController::class , 'blog']);
Route::get('test-temonial' , [ApiController::class , 'testTemonial']);
Route::get("single-blog/{id}" , [ApiController::class , 'showBlog']);
Route::get("search-product/{id}" , [ApiController::class , 'searchProduct']);
Route::get('home_covers' , [ApiController::class , 'homeCovers']);
Route::get('settings' , [ApiController::class , 'settings']);

Route::get('all-ctegories' , [ApiController::class , 'categories']);
Route::get("single-category/{id}" , [ApiController::class , 'showCategory']);

Route::get('all-products' , [ApiController::class , 'products']);
Route::get("single-product/{id}" , [ApiController::class , 'showProduct']);
Route::get("similar-product" , [ApiController::class , 'similarProduct']);

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
});


