<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html>
<head>
   <title>Mi primera página</title>
</head>
<body>
   <h1>Hola desde HTML</h1>
<?php
function sumar(int $a, int $b): int {
   return $a + $b;
}


echo sumar(5, 3);      // Funciona: 8
echo sumar("5", 3); // Error con strict_types: "5" no es un int


?>
<h2>Seguimos en HTML</h2>
</body>
</html>