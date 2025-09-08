<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit();
}

include 'backend/db.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Restrita</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/doctor.ico" type="image/x-icon">
</head>
<body>
    <header class="admin-header">
        <h1>Painel Administrativo</h1>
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

    <main class="dashboard">
        <section class="mensagem-section">
            <h2>Bem-vindo(a), Dr(a).</h2>
            <p>Selecione uma das opções abaixo para gerenciar a clínica.</p>
        </section>

        <div class="dashboard-cards">
            <div class="card">
                <h3>Gerenciar Médicos</h3>
                <p>Adicione, edite ou remova médicos do sistema.</p>
                <a href="usuarios.php" class="card-button">Acessar</a>
            </div>

            <div class="card">
                <h3>Agendamentos</h3>
                <p>Visualize e gerencie os agendamentos de consultas.</p>
                <a href="agendamentos.php" class="card-button">Acessar</a>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 - Clínica Saúde Total. Todos os direitos reservados.</p>
    </footer>
</body>
</html>