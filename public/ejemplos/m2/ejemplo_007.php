<?php
declare(strict_types=1);
// Esto es un comentario de una línea
# Esto también, pero menos común
/*
* Esto es un comentario
* de varias líneas
*/
/**
* Esta función suma dos números.
*
* @param int $a Primer número
* @param int $b Segundo número
* @return int La suma
*/
function sumar(int $a, int $b): int {
   return $a + $b;
}