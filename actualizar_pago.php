<?php
include 'conexion.php';

if(isset($_POST['id'], $_POST['pago'])){
    $id = $_POST['id'];
    $pago = $_POST['pago'];
    $sql = "UPDATE participantes SET pago=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $pago, $id);
    if($stmt->execute()){
        echo "Éxito";
    } else {
        echo "Error";
    }
    $stmt->close();
}
$conn->close();
?>
