<?php
include 'db.php';

$id = $_POST['id'];
$nome = $_POST['nome'];
$crm = $_POST['crm'];
$especialidade = $_POST['especialidade'];
$telefone = $_POST['telefone'];

$sql = "UPDATE usuarios 
        SET nome='$nome', crm='$crm', especialidade='$especialidade', telefone='$telefone' 
        WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Médico atualizado com sucesso."]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao atualizar médico."]);
}
?>