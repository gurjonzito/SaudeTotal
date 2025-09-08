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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="style.css" />
    <title>Médicos - Clínica</title>
</head>
<body>
    <header class="admin-header">
        <h1>Médicos</h1>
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

<main class="table-container" id="main-content" aria-label="Tabela de médicos">
    <table class="data-table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>CRM</th>
                <th>Especialidade</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <!-- Conteúdo via JS -->
        </tbody>
    </table>

    <div id="error-message" role="alert"></div>

    <form id="form-novo-medico">
        <h2>Cadastrar/Atualizar Médico</h2>
        <input type="text" name="nome" placeholder="Nome completo" required />
        <input type="text" name="crm" placeholder="CRM" required />
        <input type="text" name="especialidade" placeholder="Especialidade" required />
        <input type="text" name="telefone" placeholder="Telefone" required />
        <button type="submit" class="btn">Salvar Médico</button>
    </form>
</main>

    <script src="js/script-usuario.js"></script>
</body>
</html>