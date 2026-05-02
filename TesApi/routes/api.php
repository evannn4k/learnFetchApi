<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


// Route::controller(BookController::class)
//     ->group(function () {
//         Route::get("/book", "index");
//         Route::post("/book", "store");
//         Route::put("/book/{book}", "update");
//         Route::delete("/book/{book}", "destroy");
//     });

Route::apiResource('book', BookController::class);