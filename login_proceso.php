<?php
session_start();
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = $_POST['usuario'];
    $pass_input = $_POST['password'];

    if (!empty($user_input) && !empty($pass_input)) {
        // Consulta preparada para evitar inyección SQL
        // Nota: En tu SQL el campo se llama "contraseña" (con ñ)
        $sql = "SELECT * FROM public.usuario WHERE usuario = :u AND \"contraseña\" = :p";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':u', $user_input);
        $stmt->bindParam(':p', $pass_input);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Login exitoso: Guardamos datos en la sesión
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['cedula'] = $row['cedula'];
            header("Location: home.php"); // Redirige al inicio
            exit;
        } else {
            echo "<script>alert('Datos incorrectos'); window.location='login.php';</script>";
        }
    }
}
?>
