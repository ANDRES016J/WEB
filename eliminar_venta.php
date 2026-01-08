<?php
include 'config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM ventas WHERE id = $id";
    
    if (mysqli_query($conexion, $query)) {
        header("Location: ventas.php?eliminado=true");
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
}
?>