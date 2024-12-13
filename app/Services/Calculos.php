<?php

namespace App\Services;

class Calculos
{
    public function somar(int $numero1, int $numero2): int
    {
        return $numero1 + $numero2;    
    }

    public function subtrair(int $numero1, int $numero2): int
    {
        return $numero1 - $numero2;    
    }
}