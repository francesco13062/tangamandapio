<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Incidencias</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-registry">

<?php include 'navbar.php'; ?>

<div class="container-historial">
    <div class="header-historial">
        <h1 class="title-historial">Historial de Incidencias</h1>
        <p>Consulta los reportes atendidos por fecha</p>
    </div>

    <div class="filter-section">
        <form action="" method="GET" class="filter-form">
            <label for="fecha" class="label-filter">Seleccionar Fecha:</label>
            <div class="filter-controls">
                <input type="date" id="fecha" name="fecha" class="input-date">
                <button type="submit" class="btn-search">Buscar</button>
            </div>
        </form>
    </div>

    <div class="detalle-incidencia-card card-historial">
        <div class="id-badge badge-atendido">ID: 0001</div>
        <div class="status-pill">Atendido ✓</div>
        
        <div class="grid-detalle">
            <div class="item-detalle">
                <span class="label-det">Dispositivo:</span>
                <span class="val-det">Computadora de Escritorio - Dell</span>
            </div>
            <div class="item-detalle">
                <span class="label-det">Personal Asignado:</span>
                <span class="val-det">Juan Pérez</span>
            </div>
            <div class="item-detalle">
                <span class="label-det">Sede/Núcleo:</span>
                <span class="val-det">Sede Altagracia</span>
            </div>
            <div class="item-detalle">
                <span class="label-det">Departamento:</span>
                <span class="val-det">Recursos Humanos</span>
            </div>
            <div class="item-detalle">
                <span class="label-det">Fecha de Atención:</span>
                <span class="val-det">18/02/2026</span>
            </div>
        </div>

        <div class="descripcion-box box-historial">
            <span class="label-det">Descripción del reporte:</span>
            <p class="text-desc">El equipo luego de encenderlo se apaga a los 10 minutos.</p>
        </div>
    </div>
</div>

</body>
</html>
