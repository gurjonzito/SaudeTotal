<?php
include 'db.php';

$nome = $_POST['nome'];
$crm = $_POST['crm'];
$senha = $_POST['senha'];

$senhaHash = md5($senha); 

$sql = "INSERT INTO usuarios (nome, crm, senha) 
        VALUES ('$nome', '$crm', '$senhaHash')";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Usuário cadastrado com sucesso."]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao cadastrar usuário."]);
}

$conn->close();
?>