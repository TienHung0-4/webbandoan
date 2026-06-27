<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;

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

Route::prefix('products')->group(function () {
    // Lấy tất cả sản phẩm (với phân trang)
    Route::get('/', [ProductApiController::class, 'index']);
    
    // Lấy chi tiết một sản phẩm
    Route::get('/{id}', [ProductApiController::class, 'show']);
    
    // Tìm kiếm sản phẩm
    Route::get('/search/{keyword}', [ProductApiController::class, 'search']);
});
