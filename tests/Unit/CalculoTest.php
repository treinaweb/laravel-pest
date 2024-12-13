<?php

use App\Services\Calculos;

test('testa se consegue somar 2 numeros inteiros', function(){
    //Arrange
    $calculosService = new Calculos;

    //Act
    $resultado = $calculosService->somar(1, 2);

    //Asserts
    expect($resultado)
        ->toBe(3);
});

it('testa se consegue somar 2 numeros inteiros', function(){
    //Arrange
    $calculosService = new Calculos;

    //Act
    $resultado = $calculosService->somar(1, 2);

    //Asserts
    expect($resultado)
        ->toBe(3);
});