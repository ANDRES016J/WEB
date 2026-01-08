<?php
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $efectivo = $_POST['efectivo'] ?? 0;
    $qr = $_POST['qr'] ?? 0;
    $servicio = $_POST['servicio'] ?? 0;
    
    $desde = $_POST['desde_ref'];
    $hasta = $_POST['hasta_ref'];

    // Insertamos el nuevo registro manual
    $query = "INSERT INTO saldos_manuales (efectivo_bs, qr_bs, servicio_bs, fecha) 
              VALUES ('$efectivo', '$qr', '$servicio', '$hasta')";

    if (mysqli_query($conexion, $query)) {
        header("Location: cuentas.php?desde=$desde&hasta=$hasta&status=ok");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>