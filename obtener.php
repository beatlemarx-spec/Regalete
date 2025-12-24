<?php
include 'conexion.php';

$sql = "SELECT * FROM participantes";
$result = $conn->query($sql);

$participantes = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $participantes[] = $row;
    }
}

echo json_encode($participantes);
$conn->close();
?>
