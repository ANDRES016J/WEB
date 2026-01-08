<?php
// Configuración de la base de datos
$host = "localhost";    // El servidor (XAMPP siempre usa localhost)
$user = "root";         // Usuario por defecto de MySQL en XAMPP
$pass = "";             // Por defecto XAMPP no tiene contraseña
$db   = "sistema_negocio"; // El nombre de la base de datos que creamos en el paso anterior

// Crear la conexión
$conexion = mysqli_connect($host, $user, $pass, $db);

// Comprobar si la conexión funciona
if (!$conexion) {
    die("Fallo la conexión: " . mysqli_connect_error());
}

// Configurar para que reconozca tildes y eñes de Bolivia
mysqli_set_charset($conexion, "utf8");
?>