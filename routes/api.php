<?php

use Illuminate\Http\Request;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

    // Route::get('/user', function (Request $request) {
    //     return $request->user();
    // })->middleware('auth:sanctum');


    // Route::get('/posts',function(){
    //     return response()->json([
    //         'status' => 200,
    //         'message' => 'Posts retrieved successfully',
    //         'data' => [
    //             ['id' => 1, 'title' => 'Post 1', 'content' => 'Content of post 1'],
    //             ['id' => 2, 'title' => 'Post 2', 'content' => 'Content of post 2'],
    //             ['id' => 3, 'title' => 'Post 3', 'content' => 'Content of post 3'],
    //         ],
    //     ]);
    // });

Route::get('/login',function(){
    return  response()->json(['message'=>"you need to Login first"]);
})->name('login');

Route::post('/register',[AuthController::class,'register'])->name('register');
Route::post('/login',[AuthController::class,'login'])->name('login');


Route::middleware('auth:sanctum')->group(function () {

    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/{id}', [PostController::class, 'show']);
    Route::put('/posts/{id}', [PostController::class, 'update']);
    Route::delete('/posts/{id}', [PostController::class, 'destroy']);
    Route::post('/logout',[AuthController::class,'logout']);

});
