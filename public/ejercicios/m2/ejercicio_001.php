<?php
declare (strict_types=1);

// Apartado A
$nombre="Oleh";
$apellido="Rieznichenko";
echo "$nombre ", "$apellido<br>";

/* Apartado B
*/
$sumandoA=6;
$sumandoB=5;

$res=$sumandoA+$sumandoB;

echo $sumandoA+$sumandoB, "<br>";
echo $sumandoA=6, " + ", $sumandoB=5, " = ", $sumandoA+$sumandoB, "<br>";

// Apartado C
function sumar(int $A, int $B): string {
   $resultado = $A + $B;
   return "$A + $B = $resultado";
}
echo sumar(7, 2), "<br>";

// Apartado D
echo "'''''''''$sumandoA' + '$sumandoB' = ", $res,"<br>";
echo '$sumandoA', " + ", '$sumandoB', " = ", $res, "<br>";
echo '$sumandoA + $sumandoB = ', $res, "<br>";


// Apartado E
echo gettype($sumandoB),"<br>";

echo '$nombre es un ', gettype($nombre),"<br>";
echo '$sumandoA es un ', gettype($sumandoA),"<br>";

// Apartado F
$sumandoC=4;
$res=/*$sumandoA+*/$sumandoB+$sumandoC;
echo $res, "<br>";

echo /*'$sumandoA + ',*/ '$sumandoB + $sumandoC = ', $res, "<br>";