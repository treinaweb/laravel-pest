<?php

expect()->extend('toBeCustomValid', function($resultadoEsperado) {
    return $this->toBe($resultadoEsperado)
            ->toBeInt()
            ->toBeGreaterThan($resultadoEsperado-1)
            ->toBeLessThan($resultadoEsperado+1)
            ->toBeBetween($resultadoEsperado-1, $resultadoEsperado+1);
});