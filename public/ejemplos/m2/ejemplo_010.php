<?php
declare(strict_types=1);
/*
function contador(): int {
   static $cuenta = 0;
   $cuenta++;
   return $cuenta;
}
echo contador();  // 1
echo contador();  // 2
echo contador(), "<br>";  // 3
*/
function contador1(): void {
   static $cuenta = 0;
   $cuenta++;
   echo $cuenta, "<br>";
}
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();
contador1();

$nombre = "edad";
$$nombre = 30;  // crea la variable $edad con valor 30
echo $edad, "<br>";

$a = 10;
$b = &$a;  // $b es una referencia a $a
$b = 20;
echo $a;