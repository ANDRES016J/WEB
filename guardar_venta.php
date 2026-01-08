<?php
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_cliente = mysqli_real_escape_string($conexion, $_POST['nombre_cliente']);
    $total_venta_bs = $_POST['total_venta_bs'];
    $descuento_bs = $_POST['descuento_bs'];
    $total_final_bs = $_POST['total_final_bs'];
    // La fecha se guarda automáticamente como CURDATE() por la base de datos, 
    // pero la enviaremos desde PHP para asegurar consistencia.
    $fecha = date('Y-m-d');

    $query = "INSERT INTO ventas (nombre_cliente, total_venta_bs, descuento_bs, total_final_bs, fecha) 
              VALUES ('$nombre_cliente', '$total_venta_bs', '$descuento_bs', '$total_final_bs', '$fecha')";

    if (mysqli_query($conexion, $query)) {
        header("Location: ventas.php?status=success");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>