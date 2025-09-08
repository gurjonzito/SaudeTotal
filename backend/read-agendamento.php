<?php
include 'db.php';

$sql = "SELECT * FROM agendamentos ORDER BY data ASC, horario ASC";
$result = $conn->query($sql);

$agendamentos = [];
while ($row = $result->fetch_assoc()) {
    $agendamentos[] = $row;
}

header('Content-Type: application/json');
echo json_encode($agendamentos);
?>