<?php

declare(strict_types=1);

// Configuración de la conexión
$host = 'mariadb';
$puerto = 3306;
$baseDatos = 'incidencias';
$usuario = 'laravel';
$password = 'laravel';

// DSN: Data Source Name
$dsn = "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4";

// Opciones de PDO
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    // Crear la conexión
    $pdo = new PDO($dsn, $usuario, $password, $opciones);
    echo "Conexión a MariaDB correcta.<br>";
    echo "Versión del servidor: " . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . "<br>";
    echo "Base de datos: " . $baseDatos . "<br>";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}