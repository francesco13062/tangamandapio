<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidencias Pendientes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-registry">

<?php include 'navbar.php'; ?>

<div class="container-pendientes">
    <div class="header-pendientes">
        <h1 class="title-pendientes">Incidencias Pendientes</h1>
        <p>Seleccione un reporte para ver los detalles completos</p>
    </div>

    <div class="detalle-incidencia-card">
        <div class="id-badge">ID: 0001</div>
        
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
                <span class="label-det">Núcleo:</span>
                <span class="val-det">Sede Altagracia</span>
            </div>
            <div class="item-detalle">
                <span class="label-det">Departamento:</span>
                <span class="val-det">Recursos Humanos</span>
            </div>
            <div class="item-detalle">
                <span class="label-det">Fecha de Registro:</span>
                <span class="val-det">18/02/2026</span>
            </div>
        </div>

        <div class="descripcion-box">
            <span class="label-det">Descripción de la incidencia:</span>
            <p class="text-desc">El equipo luego de encenderlo se apaga a los 10 minutos.</p>
        </div>

        <div class="actions-pendientes">
            <form action="actualizar_estado.php" method="POST">
                <input type="hidden" name="id_incidencia" value="0001">
                <button type="submit" class="btn-atendido">Marcar como Atendido</button>
            </form>
            <a href="incidencia.php" class="btn-volver">Volver al menú</a>
        </div>
    </div>
</div>

</body>
</html>
