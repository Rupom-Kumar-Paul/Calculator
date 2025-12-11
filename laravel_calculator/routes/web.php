<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('calculator');
});


Route::post('calculation','CalculatorController@index');