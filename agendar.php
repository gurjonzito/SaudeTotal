<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $especialidade = $_POST['especialidade'];
    $mensagem = $_POST['mensagem'];

    // Ajuste os campos conforme sua tabela "agendamentos"
    $sql = "INSERT INTO agendamentos (paciente, email, telefone, especialidade, mensagem, status, data_criacao) 
            VALUES ('$nome', '$email', '$telefone', '$especialidade', '$mensagem', 'Pendente', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Agendamento realizado com sucesso!');window.location.href='index.html#contato';</script>";
    } else {
        echo "Erro: " . $conn->error;
    }

    $conn->close();
}
?>