<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica Saúde Total</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="img/doctor.ico" type="image/x-icon">
    <meta name="description" content="Clínica Saúde Total - Excelência em cuidados médicos">
</head>

<body>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <h1>Clínica Saúde Total</h1>
                <p>Excelência em cuidados médicos</p>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#especialidades">Especialidades</a></li>
                    <li><a href="#corpo-clinico">Corpo Clínico</a></li>
                    <li><a href="#contato">Contato</a></li>
                    <li><a href="login.html" class="login-btn">Área Médica</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home" class="home-banner">
        <div class="container">
            <div class="home-content">
                <h2>Cuidando da sua saúde com excelência</h2>
                <p>Agende sua consulta e tenha acesso aos melhores profissionais da região.</p>
                <a href="#contato" class="consulta-btn">Agendar Consulta</a>
            </div>
            <div class="home-img">
            </div>
        </div>
    </section>

    <section id="especialidades" class="esp-section">
        <div class="container">
            <h2 class="section-title">Nossas Especialidades</h2>
            <div class="esp-grid">
                <div class="esp-card">
                    <i class="fas fa-heartbeat"></i>
                    <h3>Cardiologia</h3>
                    <p>Prevenção e tratamento de doenças do coração e sistema cardiovascular.</p>
                </div>
                <div class="esp-card">
                    <i class="fas fa-bone"></i>
                    <h3>Ortopedia</h3>
                    <p>Tratamento de doenças e lesões relacionadas ao sistema musculoesquelético.</p>
                </div>
                <div class="esp-card">
                    <i class="fas fa-brain"></i>
                    <h3>Neurologia</h3>
                    <p>Diagnóstico e tratamento de distúrbios do sistema nervoso.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="corpo-clinico" class="doctor-section">
        <div class="container">
            <div class="doctor-content">
                <h2 class="section-title">Corpo Clínico</h2>
                <p>A Clínica Saúde Total conta com profissionais altamente qualificados e experientes em suas
                    respectivas áreas, garantindo o melhor atendimento para nossos pacientes.</p>

                <table class="doctor-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Especialidade</th>
                            <th>Formação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Dra. Ana Paula Silva</td>
                            <td>Cardiologia</td>
                            <td>USP - CRM/SP 123456</td>
                        </tr>
                        <tr>
                            <td>Dr. Carlos Eduardo Mendes</td>
                            <td>Ortopedia</td>
                            <td>UNIFESP - CRM/SP 654321</td>
                        </tr>
                        <tr>
                            <td>Dra. Juliana Almeida</td>
                            <td>Neurologia</td>
                            <td>UFMG - CRM/SP 789012</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="doctor-img">
                <img src="img/medico.png" alt="Médicos da clínica">
            </div>
        </div>
    </section>

    <section id="contato" class="contato-section">
        <div class="container">
            <h2 class="section-title">Entre em Contato</h2>
            <div class="contato-container">
                <div class="contato-info">
                    <h3>Informações de Contato</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Av. da Saudade, 1000 - Centro, São Paulo/SP</p>
                    <p><i class="fas fa-phone"></i> (12) 3456-7890</p>
                    <p><i class="fas fa-envelope"></i> contato@clinicasaudetotal.com.br</p>
                    <p><i class="fas fa-clock"></i> Seg-Sex: 8h-18h | Sáb: 8h-13h</p>
                </div>
                <div class="contato-form">
                    <h3>Agende sua Consulta</h3>
                    <form action="agendar.php" method="post">
    <div class="form-group">
        <input type="text" name="nome" placeholder="Seu nome" required>
    </div>
    <div class="form-group">
        <input type="email" name="email" placeholder="Seu e-mail" required>
    </div>
    <div class="form-group">
        <input type="tel" name="telefone" placeholder="Seu telefone">
    </div>
    <div class="form-group">
        <select name="especialidade" required>
            <option value="">Selecione a especialidade</option>
            <option value="Cardiologia">Cardiologia</option>
            <option value="Ortopedia">Ortopedia</option>
            <option value="Neurologia">Neurologia</option>
        </select>
    </div>
    <div class="form-group">
        <textarea name="mensagem" placeholder="Descreva brevemente o motivo da consulta"
            rows="5"></textarea>
    </div>
    <button type="submit" class="submit-btn">Enviar Solicitação</button>
</form>

                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2025 - Clínica Saúde Total. Todos os direitos reservados.</p>
    </footer>
</body>

</html>