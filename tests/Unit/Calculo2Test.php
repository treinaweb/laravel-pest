<?php

use App\Services\Calculos;
use PHPUnit\Framework\TestCase;

uses(TestCase::class);

test('teste de teste', function(){
    //Arrange
    //Act
    $resultado = somarUmMaisDois();

    //Asserts
    expect($resultado)
        ->toBe(3)
        ->toBeInt()
        ->toBeGreaterThan(2)
        ->toBeLessThan(4)
        ->toBeBetween(2, 4);

    $this->assertEquals(3, $resultado);
});