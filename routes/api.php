
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::post('issueToken', [AuthController::class, 'issueToken']);
Route::post('register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::post('products/{id}/image', [ProductController::class, 'uploadImage'])
        ->name('products.uploadImage');
});
