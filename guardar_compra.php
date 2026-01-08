<?php
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibimos los datos del formulario
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $empresa = mysqli_real_escape_string($conexion, $_POST['empresa']);
    $cantidad = $_POST['cantidad'];
    $precio_usd = $_POST['precio_usd'];
    $tipo_cambio = $_POST['tipo_cambio'];
    $total_bs = $_POST['total_bs'];
    $precio_venta_bs = $_POST['precio_venta_bs'];
    $fecha = date('Y-m-d');

    // Calculamos el precio en Bs unitario para la columna precio_bs
    $precio_bs = $precio_usd * $tipo_cambio;

    // Insertamos en la base de datos
    $query = "INSERT INTO compras (nombre, empresa, cantidad, precio_usd, tipo_cambio, precio_bs, total_bs, precio_venta_bs, fecha) 
              VALUES ('$nombre', '$empresa', '$cantidad', '$precio_usd', '$tipo_cambio', '$precio_bs', '$total_bs', '$precio_venta_bs', '$fecha')";

    if (mysqli_query($conexion, $query)) {
        header("Location: compras.php?status=success");
    } else {
        echo "Error en el registro: " . mysqli_error($conexion);
    }
}
?>