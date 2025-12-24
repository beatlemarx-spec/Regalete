<?php
include 'conexion.php';

if(isset($_POST['nombre'])){
    $nombre = $_POST['nombre'];
    $sql = "INSERT INTO participantes (nombre) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nombre);
    if($stmt->execute()){
        echo "Éxito";
    } else {
        echo "Error";
    }
    $stmt->close();
}
$conn->close();
?>
