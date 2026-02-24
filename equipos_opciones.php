<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Equipos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-home">
<?php include 'navbar.php'; ?>

    <div class="container-home">
        <header class="header-home">
            <h1 class="title-home">Gestión de Equipos</h1>
            <p>Selecciona una acción para continuar</p>
        </header>

        <div class="grid-home">
            <a href="equipos.php" class="card-home">
                <div class="icon-home color-equipos">📋</div>
                <div class="card-content-home">
                    <h3>Listado de Equipos</h3>
                    <p>Visualiza y administra el inventario existente.</p>
                </div>
                <div class="btn-home-arrow">→</div>
            </a>

            <a href="registro.php" class="card-home">
                <div class="icon-home color-incidencias">➕</div>
                <div class="card-content-home">
                    <h3>Registrar Nuevo</h3>
                    <p>Añade hardware nuevo al sistema.</p>
                </div>
                <div class="btn-home-arrow">→</div>
            </a>
        </div>

        <div style="margin-top: 50px;">
            <a href="home.php" style="color: #64748b; text-decoration: none; font-weight: 600;">
                ← Volver al Menú Principal
            </a>
        </div>
    </div>
</body>
</html>
