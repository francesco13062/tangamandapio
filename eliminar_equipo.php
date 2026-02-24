<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['serial'])) {
    $serial = $_GET['serial'];

    try {
        $sql = "DELETE FROM public.equipos WHERE serial = :ser";
        $stmt = $db->prepare($sql);
        $stmt->execute([':ser' => $serial]);

        header("Location: equipos.php?delete=success");
    } catch (PDOException $e) {
        echo "Error al eliminar: " . $e->getMessage();
    }
} else {
    header("Location: equipos.php");
}
