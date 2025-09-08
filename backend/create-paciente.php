<?php
include 'db.php';

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];

$sql = "INSERT INTO pacientes (nome, cpf, telefone, email) 
        VALUES ('$nome', '$cpf', '$telefone', '$email')";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Paciente cadastrado com sucesso."]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao cadastrar paciente."]);
}
?>