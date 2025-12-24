<?php
$servername = "localhost";
$username = "root"; // usuario por defecto en XAMPP
$password = "";     // contraseña por defecto en XAMPP
$dbname = "colecta_navidad";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Revisar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
