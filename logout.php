<?php
session_start(); // Une la petición a la sesión actual
session_unset(); // Libera todas las variables de sesión
session_destroy(); // Destruye la sesión físicamente en el servidor

// Redirige al login
header("Location: login.php");
exit();
?>
