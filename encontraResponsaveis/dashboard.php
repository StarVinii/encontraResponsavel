<?php
require_once 'protect.php'; // Verifica 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Sistema</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2>Bem-vinda ao sistema</h2>
    <p>Usuário logado: <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong></p> <!-- Pega o nome do usuário salvo na  --> 
<!-- htmlspecialchars --> 
    <ul>
        <li><a href="cadastrar_estudante.php">Cadastrar estudante</a></li>
        <li><a href="cadastrar_responsavel.php">Cadastrar responsável</a></li>
        <li><a href="listar_estudantes.php">Pesquisar estudante</a></li>
        <li><a href="pesquisar_responsavel.php">Pesquisar responsável</a></li>
        <li><a href="abrir_whatsapp.php">Abrir contato no WhatsApp</a></li>
    </ul>

    <a href="logout.php">Sair</a> <!-- Chama a página PHP que limpa a sessão --> 
    </div>
</body>
</html>