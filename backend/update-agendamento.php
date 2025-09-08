<?php
include 'db.php';

$id = $_POST['id'];
$paciente = $_POST['paciente'];
$medico = $_POST['medico'];
$data_hora = $_POST['data_hora'];
$estado = $_POST['estado'];

$sql = "UPDATE agendamentos 
        SET paciente_id='$paciente', medico_id='$medico', data_hora='$data_hora', estado='$estado' 
        WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Agendamento atualizado com sucesso."]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao atualizar agendamento."]);
}
?>