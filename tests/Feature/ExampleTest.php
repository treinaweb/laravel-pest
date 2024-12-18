<?php

use App\Services\Calculos;
use function Pest\Laravel\{get};

it('Verifica se soma 2 numeros corretamente via rota', function () {
    //Arrange
    $calculoService = Mockery::mock(Calculos::class);
    $calculoService->shouldReceive('somar')
                ->once()
                ->with(10, 20)
                ->andReturn(30);
    app()->instance(Calculos::class, $calculoService);

    $url = '/somar?num1=10&num2=20';

    //Act
    $response = get($url);

    //Asserts
    expect($response->status())->toBe(200);
    expect($response->content())
        ->json()
        ->resultado->toBe(30);
});

test('Verifica o conteudo da view welcome', function(){
    $response = get('/');

    expect($response)->toMatchSnapshot();
});
