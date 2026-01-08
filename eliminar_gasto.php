<?php
include 'config/db.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM gastos WHERE id = $id";
    if (mysqli_query($conexion, $query)) {
        header("Location: gastos.php?eliminado=ok");
    }
}
?>