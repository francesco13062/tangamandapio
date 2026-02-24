<?php
session_start();
// Si la variable de sesión 'usuario' no existe, redirigir al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Sistema de Inventario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-home">

<?php include 'navbar.php'; ?>

<div class="container-home">
    <div class="header-home">
        <h1 class="title-home">Panel de Control</h1>
        <p>¿Qué desea gestionar el día de hoy?</p>
    </div>

    <div class="grid-home">
        <a href="equipos_opciones.php" class="card-home">
            <div class="icon-home color-equipos">💻</div>
            <div class="card-content-home">
                <h3>Equipos</h3>
                <p>Lista e ngresa nuevos activos, dispositivos y componentes al sistema.</p>
            </div>
            <span class="btn-home-arrow">→</span>
        </a>

        <a href="incidencia.php" class="card-home">
            <div class="icon-home color-incidencias">⚠️</div>
            <div class="card-content-home">
                <h3>Incidencias</h3>
                <p>Reportar fallas, revisar el historial o gestionar pendientes.</p>
            </div>
            <span class="btn-home-arrow">→</span>
        </a>
    </div>
</div>

<footer class="footer-home">
    <p>Desarrollado por el analista <strong>Francesco Figueroa</strong></p>
    <p>Dirigido al Departamento del <strong>CECIEC, UNEXCA</strong></p>
</footer>

</body>
</html>
