<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario']) || !isset($_GET['serial'])) {
    header("Location: equipos.php");
    exit();
}

$serial = $_GET['serial'];

// Obtener datos actuales
$stmt = $db->prepare("SELECT * FROM public.equipos WHERE serial = ?");
$stmt->execute([$serial]);
$equipo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$equipo) { die("Equipo no encontrado."); }

// Procesar la actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "UPDATE public.equipos SET 
                componentes = :comp, 
                id_sede = :sede, 
                id_departamento = :depto, 
                bien_nacional = :bien
                WHERE serial = :ser";
        
        $update = $db->prepare($sql);
        $update->execute([
            ':comp'  => $_POST['componentes'],
            ':sede'  => (int)$_POST['id_sede'],
            ':depto' => (int)$_POST['id_departamento'],
            ':bien'  => !empty($_POST['bien_nacional']) ? (int)$_POST['bien_nacional'] : null,
            ':ser'   => $serial
        ]);

        header("Location: equipos.php?update=success");
        exit();
    } catch (PDOException $e) {
        $error = "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Equipo</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-registry">
    <div class="container-registry">
        <h1 class="title-registry">Modificar Equipo: <?= htmlspecialchars($serial) ?></h1>
        
        <form method="POST">
            <div class="grid-form">
                <div class="flex-col">
                    <label>Componentes:</label>
                    <input type="text" name="componentes" class="input-reg" value="<?= htmlspecialchars($equipo['componentes']) ?>">
                </div>

                <div class="flex-col">
                    <label>ID Sede:</label>
                    <input type="number" name="id_sede" class="input-reg" value="<?= $equipo['id_sede'] ?>" required>
                </div>

                <div class="flex-col">
                    <label>ID Departamento:</label>
                    <input type="number" name="id_departamento" class="input-reg" value="<?= $equipo['id_departamento'] ?>" required>
                </div>

                <div class="flex-col">
                    <label>Bien Nacional:</label>
                    <input type="number" name="bien_nacional" class="input-reg" value="<?= $equipo['bien_nacional'] ?>">
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn-submit-reg">Guardar Cambios</button>
                <a href="equipos.php" style="margin-left: 10px;">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
