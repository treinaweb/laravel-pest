<?php

use App\Services\Calculos;

describe('Teste do serviço de calculos matemáticos', function(){
    test('testa se consegue somar 2 numeros inteiros', function(){
        //Arrange
        $calculosService = new Calculos;
    
        //Act
        $resultado = $calculosService->somar(1, 2);
    
        //Asserts
        expect($resultado)
            ->toBe(3)
            ->toBeInt()
            ->toBeGreaterThan(2)
            ->toBeLessThan(4)
            ->toBeBetween(2, 4);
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

    test('testa se consegue subtrair 2 numeros inteiros', function(){
        //Arrange
        $calculosService = new Calculos;
    
        //Act
        $resultado = $calculosService->subtrair(2, 1);
    
        //Asserts
        expect($resultado)
            ->toBe(1);
    });
});
