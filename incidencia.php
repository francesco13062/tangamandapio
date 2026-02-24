<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Incidencias</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-incidencias">

<?php include 'navbar.php'; ?>

<div class="container-incidencias">
    <h1 class="title-incidencias">Gestión de Incidencias</h1>
    <p class="subtitle-incidencias">Selecciona una acción para continuar</p>

    <div class="grid-options">
        <a href="incidencia_r01.php" class="card-option">
            <div class="icon-box color-new">➕</div>
            <div class="card-content">
                <h3>Registrar nueva incidencia</h3>
                <p>Reportar una falla técnica o requerimiento nuevo.</p>
            </div>
        </a>

        <a href="incidencia_h01.php" class="card-option">
            <div class="icon-box color-history">📋</div>
            <div class="card-content">
                <h3>Historial</h3>
                <p>Consultar todas las incidencias registradas anteriormente.</p>
            </div>
        </a>

        <a href="incidencia_p01.php" class="card-option">
            <div class="icon-box color-pending">⏳</div>
            <div class="card-content">
                <h3>Incidencias pendientes</h3>
                <p>Ver y gestionar reportes que aún no se han resuelto.</p>
            </div>
        </a>
    </div>
</div>

</body>
</html>
