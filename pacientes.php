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
    <title>Pacientes</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/doctor.ico" type="image/x-icon">
</head>
<body>
    <header class="admin-header">
        <h1>Pacientes</h1>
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

<main class="table-container" id="main-content" aria-label="Tabela de pacientes">
    <table class="data-table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <!-- Conteúdo via JS -->
        </tbody>
    </table>

    <div id="error-message" role="alert"></div>

    <section class="form-section">
        <h2>Cadastrar/Atualizar Paciente</h2>
        <form id="form-novo-paciente" class="admin-form">
            <div class="form-group">
                <input type="text" name="nome" placeholder="Nome completo" required />
                <input type="text" name="cpf" placeholder="CPF" required />
            </div>
            <div class="form-group">
                <input type="text" name="telefone" placeholder="Telefone" required />
                <input type="email" name="email" placeholder="E-mail" required />
            </div>
            <button type="submit" class="btn">Salvar Paciente</button>
        </form>
    </section>
</main>

    <script src="js/script-paciente.js"></script>
</body>
</html>