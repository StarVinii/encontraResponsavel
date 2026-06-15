<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$nome = trim($_POST['nome'] ?? '');
$curso = trim($_POST['curso'] ?? '');
$ano_ingresso = (int) ($_POST['ano_ingresso'] ?? 0);

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);

$resultado = $crud->inserirEstudante($nome, $curso, $ano_ingresso);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Salvar Estudante</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php if ($resultado): ?>
        <div class="mensagem-sucesso">Estudante cadastrado com sucesso!</div>
    <?php else: ?>
        <div class="mensagem-erro">Erro ao cadastrar estudante.</div>
    <?php endif; ?>

    <br>

    <a class="btn" href="cadastrar_estudante.php">Cadastrar outro estudante</a>
    <a class="btn btn-laranja" href="dashboard.php">Voltar ao Painel</a>
</div>

</body>
</html>