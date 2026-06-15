<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$estudante_id = (int) ($_POST['estudante_id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$parentesco = trim($_POST['parentesco'] ?? '');

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);

$resultado = $crud->inserirResponsavel($estudante_id, $nome, $telefone, $parentesco);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Salvar Responsável</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php if ($resultado): ?>
        <div class="mensagem-sucesso">Responsável cadastrado com sucesso!</div>
    <?php else: ?>
        <div class="mensagem-erro">Erro ao cadastrar responsável.</div>
    <?php endif; ?>

    <br>

    <a class="btn" href="cadastrar_responsavel.php">Cadastrar outro responsável</a>
    <a class="btn btn-laranja" href="dashboard.php">Voltar ao Painel</a>
</div>

</body>
</html>