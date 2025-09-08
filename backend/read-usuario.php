<?php
include 'db.php';

$sql = "SELECT * FROM usuarios ORDER BY nome ASC";
$result = $conn->query($sql);

$medicos = [];
while ($row = $result->fetch_assoc()) {
    $medicos[] = $row;
}

header('Content-Type: application/json');
echo json_encode($medicos);
?>