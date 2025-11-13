<?php
$servername = "mysql";
$username = "root";
$password = "123456";
$database = "practica7db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h1>Hola Mundo desde PHP + Docker!</h1>";
    echo "<p>Conexión exitosa a MySQL</p>";
} catch(PDOException $e) {
    echo "<h1>No se pudo conectar a MySQL</h1>";
    echo "Error: " . $e->getMessage();
}
