<?php

use App\Services\Calculos;

function somarUmMaisDois(){
    $calculosService = new Calculos;

    return $calculosService->somar(1, 2);
}