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

    public function dividir(int $numero1, int $numero2): float
    {
        if ($numero2 === 0) {
            throw new \InvalidArgumentException("Divisor não pode ser zero.");
        }

        return $numero1 / $numero2;
    }
}