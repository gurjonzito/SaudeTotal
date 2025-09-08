<?php
include 'db.php';

$paciente = $_POST['paciente'];
$medico = $_POST['medico'];
$especialidade = $_POST['especialidade'];
$data_hora = $_POST['data_hora'];
$estado = $_POST['estado'];

$sql = "INSERT INTO agendamentos (paciente, medico, data_hora, horario, estado) 
        VALUES ('$paciente', '$medico', '$data_hora', '$horario', '$estado')";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Agendamento cadastrado com sucesso."]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao cadastrar agendamento."]);
}
?>