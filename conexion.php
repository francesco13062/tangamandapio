<?php
// Datos de conexión basados en tu respaldo.sql
$host = "localhost";
$port = "5432";
$dbname = "pruebadb";
$user = "postgres";
$password = "123456";

try {
    $db = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit;
}
?>
