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
        ->toBeCustomValid(3);

    $this->assertEquals(3, $resultado);
});