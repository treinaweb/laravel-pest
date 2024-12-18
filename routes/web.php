<?php

use App\Services\Calculos;
use Illuminate\Support\Facades\Route;

Route::get('/somar', function (Calculos $calculoService) {
    $resultadoSoma = $calculoService->somar(
        request('num1'),
        request('num2')
    );

    return ['resultado' => $resultadoSoma];
});

Route::get('/', function(){
    return view('welcome');
});