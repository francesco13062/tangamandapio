<?php
session_start();
require_once 'conexion.php';

// Protección de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

try {
    // Consulta optimizada para traer datos del equipo, responsable y departamento
    $query = "SELECT 
                e.serial, 
                e.dispositivo, 
                e.componentes, 
                e.mac_address,
                e.bien_nacional,
                emp.nombre || ' ' || emp.apellido AS responsable,
                d.departamento AS nombre_depto
              FROM public.equipos e
              INNER JOIN public.empleados emp ON e.personal_asignado = emp.cedula
              INNER JOIN public.departamento d ON e.id_departamento = d.id_departamento
              ORDER BY e.serial DESC";
              
    $stmt = $db->query($query);
    $equipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error en la base de datos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Equipos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-home">

    <?php include 'navbar.php'; ?>

    <div class="container-home main-content">
        <header class="header-home">
            <h1 class="title-home">Inventario de Equipos</h1>
            <p>Gestión de hardware y asignaciones</p>
        </header>

        <?php if (isset($_GET['update']) && $_GET['update'] == 'success'): ?>
            <div style="color: #166534; background: #dcfce7; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">
                ✔ Equipo actualizado correctamente.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['delete']) && $_GET['delete'] == 'success'): ?>
            <div style="color: #991b1b; background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">
                ✔ Equipo eliminado del sistema.
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div style="color: #ef4444; background: #fee2e2; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="container-tabla">
            <table class="tabla-inventario">
                <thead>
                    <tr>
                        <th>Serial</th>
                        <th>Dispositivo</th>
                        <th>Componentes</th>
                        <th>MAC Address</th>
                        <th>Bien Nac.</th>
                        <th>Responsable</th>
                        <th>Departamento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($equipos)): ?>
                        <?php foreach ($equipos as $equipo): ?>
                            <tr>
                                <td class="txt-bold"><?php echo htmlspecialchars($equipo['serial']); ?></td>
                                <td><?php echo htmlspecialchars($equipo['dispositivo']); ?></td>
                                <td><?php echo htmlspecialchars($equipo['componentes']); ?></td>
                                <td><?php echo htmlspecialchars($equipo['mac_address']); ?></td>
                                <td><?php echo htmlspecialchars($equipo['bien_nacional']); ?></td>
                                <td><?php echo htmlspecialchars($equipo['responsable']); ?></td>
                                <td><?php echo htmlspecialchars($equipo['nombre_depto']); ?></td>
                                <td style="white-space: nowrap;">
                                    <a href="editar_equipo.php?serial=<?php echo urlencode($equipo['serial']); ?>" 
                                       class="btn-edit">
                                       Editar
                                    </a>

                                    <a href="eliminar_equipo.php?serial=<?php echo urlencode($equipo['serial']); ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('¿Estás seguro de que deseas eliminar el equipo con serial <?php echo $equipo['serial']; ?>?')">
                                       Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="txt-center" style="padding: 30px;">
                                No hay equipos registrados en este momento.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="footer-controles">
            <a href="equipos_opciones.php" class="link-volver">← Volver a Opciones</a>
        </div>
    </div>
</body>
</html>
