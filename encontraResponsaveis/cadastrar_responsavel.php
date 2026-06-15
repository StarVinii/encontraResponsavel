<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);
$estudantes = $crud->listarEstudantes();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Responsável</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <h2>Cadastrar Responsável</h2>

    <form action="salvar_responsavel.php" method="POST">

     <label>Pesquisar estudante:</label>
<input type="text" id="pesquisaEstudante" placeholder="Digite o nome do estudante">

<br><br>

<label>Estudante:</label>
<select name="estudante_id" id="estudante_id" required>
    <option value="">Selecione um estudante</option>

    <?php foreach ($estudantes as $estudante): ?>
        <option value="<?php echo $estudante->id; ?>">
            <?php echo htmlspecialchars($estudante->nome); ?>
        </option>
    <?php endforeach; ?>
</select>

        <br><br>

        <label>Nome do responsável:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" required>

        <br><br>

        <label>Parentesco:</label>
        <input type="text" name="parentesco" required>

        <br><br>

        <button type="submit">Salvar Responsável</button>
    </form>

    <br>
    <a href="dashboard.php">Voltar ao Painel</a>
</div>

<script>
const pesquisa = document.getElementById('pesquisaEstudante');
const select = document.getElementById('estudante_id');
const opcoes = Array.from(select.options);

pesquisa.addEventListener('input', function () {
    const termo = pesquisa.value.toLowerCase();

    select.innerHTML = '';

    opcoes.forEach(function (opcao) {
        const texto = opcao.text.toLowerCase();

        if (texto.includes(termo) || opcao.value === '') {
            select.appendChild(opcao);
        }
    });
});
</script>

</body>
</html>