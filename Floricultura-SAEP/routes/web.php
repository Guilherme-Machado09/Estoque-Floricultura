<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;

Route::get('/', function (){
    return redirect()->route('login');
});


Route::middleware('auth')->group(function () {
    Route::resource('produtos', ProdutoController::class);
});

