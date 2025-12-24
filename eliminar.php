<?php
include 'conexion.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $sql = "DELETE FROM participantes WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        echo "Éxito";
    } else {
        echo "Error";
    }
    $stmt->close();
}
$conn->close();
?>
