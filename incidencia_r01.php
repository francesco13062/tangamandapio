<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Incidencia</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-registry">

<?php include 'navbar.php'; ?>

<div class="container-form-incidencia">
    
    <div class="form-header">
        <h1 class="title-reg-inc">Nueva Incidencia</h1>
        <p>Completa los datos del equipo y el reporte de la falla</p>
    </div>

    <form action="guardar_incidencia.php" method="POST" class="form-inc-layout">
        
        <div class="input-group-inc">
            <label class="label-inc">Serial del Equipo</label>
            <input type="text" name="serial" placeholder="Ingrese el serial" class="input-inc" required>
        </div>

        <div class="input-group-inc">
            <label class="label-inc">Bien Nacional</label>
            <input type="text" name="bien_nacional" placeholder="Ingrese el código de bien nacional" class="input-inc" required>
        </div>

        <div class="input-group-inc">
            <label class="label-inc">Descripción de la Incidencia</label>
            <textarea name="descripcion" placeholder="Explique detalladamente la falla..." class="textarea-inc" rows="6" required></textarea>
        </div>

        <div class="btn-group-inc">
            <button type="submit" class="btn-send-inc">Enviar Reporte</button>
            <a href="incidencia.php" class="btn-cancel-inc">Cancelar</a>
        </div>

    </form>
</div>

</body>
</html>
