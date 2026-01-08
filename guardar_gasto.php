<?php
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $monto_bs = $_POST['monto_bs'];
    $categoria = $_POST['categoria'];
    $fecha = date('Y-m-d');

    $query = "INSERT INTO gastos (descripcion, monto_bs, categoria, fecha) 
              VALUES ('$descripcion', '$monto_bs', '$categoria', '$fecha')";

    if (mysqli_query($conexion, $query)) {
        header("Location: gastos.php?status=ok");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>