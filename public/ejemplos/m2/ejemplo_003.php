<?php

declare(strict_types=1);
function sumar(int $a, int $b): int {
   return $a + $b;
}
echo sumar(5, 3);      // Funciona: 8
echo sumar("5", 3);    // Error: "5" no es un int