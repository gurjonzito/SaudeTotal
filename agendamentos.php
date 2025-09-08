<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit();
}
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
        <h1>Agendamentos</h1>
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

<main class="table-container" id="main-content" aria-label="Tabela de agendamentos">
    <table class="data-table">
        <thead>
            <tr>
                <th>Paciente</th>
                <th>Médico</th>
                <th>Data</th>
                <th>Horário</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <!-- Conteúdo via JS -->
        </tbody>
    </table>

    <div id="error-message" role="alert"></div>

    <form id="form-novo-agendamento">
        <h2>Cadastrar/Atualizar Agendamento</h2>
        <input type="text" name="paciente" placeholder="Nome do Paciente" required />
        <input type="text" name="medico" placeholder="Nome do Médico" required />
        <input type="date" name="data" required />
        <input type="time" name="horario" required />
        <select name="status" required>
            <option value="">Selecione</option>
            <option value="Agendado">Agendado</option>
            <option value="Concluído">Concluído</option>
            <option value="Cancelado">Cancelado</option>
        </select>
        <button type="submit" class="btn">Salvar Agendamento</button>
    </form>
</main>

    <script src="js/script-agendamento.js"></script>
</body>
</html>