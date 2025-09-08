<?php
include 'db.php';

$id = $_POST['id'];
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];

$sql = "UPDATE pacientes 
        SET nome='$nome', cpf='$cpf', telefone='$telefone', email='$email' 
        WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Paciente atualizado com sucesso."]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao atualizar paciente."]);
}
?>