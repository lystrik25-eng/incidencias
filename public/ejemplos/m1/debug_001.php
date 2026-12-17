<?php

declare(strict_types=1);

// Detalle técnico: forzamos que la salida se envíe al navegador
// según se ejecuta, para ver las líneas aparecer mientras avanzamos.
// No es parte de la lección; no hace falta entenderlo ahora.
if (ob_get_level() > 0) {
    ob_end_flush();
}

echo "Paso 1: arranca el script<br>"; flush();

$nombre = "Ana";
echo "Paso 2: hola, $nombre<br>"; flush();

$edad = 30;
echo "Paso 3: tienes $edad años<br>"; flush();

$edad = $edad + 1;
echo "Paso 4: el año que viene tendrás $edad<br>"; flush();

echo "Paso 5: fin del script<br>"; flush();