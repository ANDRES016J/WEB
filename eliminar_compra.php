<?php
include 'config/db.php';

// Verificamos que el ID exista en la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consulta SQL para eliminar
    $query = "DELETE FROM compras WHERE id = $id";

    if (mysqli_query($conexion, $query)) {
        // Redirigir de nuevo a la tabla de compras
        header("Location: compras.php?eliminado=true");
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
}
?>