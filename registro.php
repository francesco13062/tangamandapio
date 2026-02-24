<?php
session_start();
require_once 'conexion.php';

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
    <title>Registro de equipos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-registry">
<?php include 'navbar.php'; ?>


<div class="container-registry">
 
    <h1 class="title-registry">Nuevo Registro</h1>

    <form action="registro_proceso.php" method="POST">
        <div class="grid-form">

            <div class="flex-col">
                <label class="label-reg">Dispositivo:</label>
                <input type="text" name="dispositivo" class="input-reg" required>
            </div>

            <div class="flex-col">
                <label class="label-reg">Serial (Llave Primaria):</label>
                <input type="text" name="serial" class="input-reg" required>
            </div>

            <div class="flex-col">
                <label class="label-reg">Componentes/Descripción:</label>
                <input type="text" name="componentes" class="input-reg">
            </div>

            <div class="flex-col">
                <label class="label-reg">Personal Asignado (Cédula):</label>
                <input type="number" name="personal_asignado" class="input-reg" required>
            </div>

            <div class="flex-col">
                <label class="label-reg">ID Sede (Núcleo):</label>
                <input type="number" name="id_sede" class="input-reg" required>
            </div>

            <div class="flex-col">
                <label class="label-reg">ID Departamento:</label>
                <input type="number" name="id_departamento" class="input-reg" required>
            </div>

            <div class="flex-col">
                <label class="label-reg">Bien Nacional:</label>
                <input type="number" name="bien_nacional" class="input-reg">
            </div>

            <div class="flex-col">
                <label class="label-reg">MAC Address:</label>
                <input type="text" name="mac_address" class="input-reg">
            </div>

        </div>

        <div class="btn-container">
            <button type="submit" class="btn-submit-reg">Registrar Equipo</button>
        </div>
    </form>
</div>

</body>
</html>
