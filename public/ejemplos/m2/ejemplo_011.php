<?php
declare(strict_types=1);
$numero = 10;
$referenciaANumero = &$numero;  // $referenciaANumero es una referencia a $numero
$referenciaANumero = 20;
echo $numero, "<br>";  // 20

echo 'Él dijo "hola"', "<br>";  // Comillas simples porque hay dobles dentro
echo "Él dijo 'hola'";  // Comillas dobles porque hay simples dentro