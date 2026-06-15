<?php
require_once 'protect.php'; // Tem sessão? Sim: Entra | Não: Volta para o login
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Estudante</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2>Cadastrar Estudante</h2>
    <p>
        Usuário logado:
        <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>
    </p>
    <hr>
    <form action="salvar_estudante.php" method="POST">
        <div>
            <label for="nome">Nome do Estudante:</label>
            <br>
            <input type="text" id="nome" name="nome" required>
        </div>
        <br>
        <div>
            <label for="curso">Curso:</label>
            <br>
            <input type="text" id="curso" name="curso" required>
          </div>
        <br>
        <div>
            <label for="ano_ingresso">Ano de Ingresso:</label>
            <br>
            <input type="number" id="ano_ingresso" name="ano_ingresso" min="2020" max="2035" required >
        </div>
        <br>
        <button type="submit">
            Salvar Estudante
        </button>
    </form>
    <br>
    <a href="dashboard.php">Voltar ao Painel</a>
    </div>
</body>
</html>