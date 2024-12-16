<?php

use App\Services\Calculos;
use PHPUnit\Framework\TestCase;

uses(TestCase::class);

beforeEach(function(){
    $this->calculosService = new Calculos;
});

describe('Teste do serviço de calculos matemáticos', function(){
    test('testa se consegue somar 2 numeros inteiros', function(){
        //Arrange
        //Act
        $resultado = $this->calculosService->somar(1, 2);
    
        //Asserts
        expect($resultado)
            ->toBe(3)
            ->toBeInt()
            ->toBeGreaterThan(2)
            ->toBeLessThan(4)
            ->toBeBetween(2, 4);

        $this->assertEquals(3, $resultado);
    });
    
    it('testa se consegue somar 2 numeros inteiros', function(){
        //Arrange
        //Act
        $resultado = $this->calculosService->somar(1, 2);
    
        //Asserts
        expect($resultado)
            ->toBe(3);
    });

    test('testa se consegue subtrair 2 numeros inteiros', function($num1, $num2, $resultadoEsperado){
        //Arrange
        //Act
        $resultado = $this->calculosService->subtrair($num1, $num2);
    
        //Asserts
        expect($resultado)
            ->toBe($resultadoEsperado);
    })->with('operacoes');

    test('verifica se consegue fazer 2 operacoes em seguida', function(){
        //Arrange
        //Act
        $resultadoSoma = $this->calculosService->somar(2, 8);

        $resultadoSubtracao = $this->calculosService->subtrair($resultadoSoma, 5);

        //Asserts
        expect($resultadoSoma)
            ->not->toBeNull()
            ->toBe(10)
            ->not->toBeString()
            ->and($resultadoSubtracao)
                ->toBe(5)
                ->toBeInt()
                ->not->toBeString();
    });
});

test('teste de teste', function(){
    //Arrange
    //Act
    $resultado = $this->calculosService->somar(1, 2);

    //Asserts
    expect($resultado)
        ->toBe(3)
        ->toBeInt()
        ->toBeGreaterThan(2)
        ->toBeLessThan(4)
        ->toBeBetween(2, 4);

    $this->assertEquals(3, $resultado);
});