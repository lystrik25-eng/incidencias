<?php
declare(strict_types=1);


//
function saludar(string $nombre): void {
   echo "Hola, " . $nombre, "<br>";
}
$nombre = "Ana";
saludar($nombre);

// Sustitucion del valor
function saludar1(string $nombre): void {
   echo "Hola, " . $nombre . "<br>";
}
$nombre = "Maja";
saludar($nombre);

$nombre = "Carlos";
saludar($nombre);