<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Preparar los datos y convertir a entero los campos necesarios
    $datos = [
        ':comp'    => $_POST['componentes'],
        ':pers'    => (int)$_POST['personal_asignado'],
        ':sede'    => (int)$_POST['id_sede'],
        ':ser'     => $_POST['serial'],
        ':bien'    => !empty($_POST['bien_nacional']) ? (int)$_POST['bien_nacional'] : null,
        ':depto'   => (int)$_POST['id_departamento'],
        ':disp'    => $_POST['dispositivo'],
        ':mac'     => $_POST['mac_address']
    ];

    try {
        $sql = "INSERT INTO public.equipos 
                (componentes, personal_asignado, id_sede, serial, bien_nacional, id_departamento, dispositivo, mac_address) 
                VALUES 
                (:comp, :pers, :sede, :ser, :bien, :depto, :disp, :mac)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($datos);

        header("Location: equipos.php?registro=exitoso");
        exit();
    } catch (PDOException $e) {
        // Si hay error de llave foránea o serial duplicado
        echo "Error en el registro: " . $e->getMessage();
    }
}
