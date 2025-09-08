<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit();
}

include 'db.php';
$sql = "SELECT * FROM agendamentos ORDER BY data_criacao DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/doctor.ico" type="image/x-icon">
</head>
<body>
    <header class="admin-header">
        <h1>Solicitações</h1>
        <nav class="main-nav">
            <ul>
                <li><a href="admin.php">Home</a></li>
                <li><a href="usuarios.php">Médicos</a></li>
                <li><a href="pacientes.php">Pacientes</a></li>
                <li><a href="agendamentos.php">Agendamentos</a></li>
                <li><a href="mensagens.php">Mensagens</a></li>
                <li><a href="index.php">Sair</a></li>
            </ul>
        </nav>
    </header>

<main class="mensagens-container">
    <h2>Agendamentos de Consultas</h2>
    <table class="mensagens-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Paciente</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Especialidade</th>
                <th>Mensagem</th>
                <th>Status</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['paciente'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['telefone'] ?></td>
                    <td><?= $row['especialidade'] ?></td>
                    <td><?= $row['mensagem'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['data_criacao'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>
</body>
</html>