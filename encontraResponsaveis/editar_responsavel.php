<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: pesquisar_responsavel.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $estudante_id = (int) ($_POST['estudante_id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $parentesco = trim($_POST['parentesco'] ?? '');

    $crud->atualizarResponsavel($id, $estudante_id, $nome, $telefone, $parentesco);

    header('Location: pesquisar_responsavel.php');
    exit;
}

$responsavel = $crud->buscarResponsavelPorId($id);
$estudantes = $crud->listarEstudantes();

if (!$responsavel) {
    header('Location: pesquisar_responsavel.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Responsável</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Editar Responsável</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($responsavel->id); ?>">

        <label>Pesquisar estudante:</label>
        <input type="text" id="pesquisaEstudante" placeholder="Digite o nome do estudante">

        <br><br>

        <label>Estudante:</label>
        <select name="estudante_id" id="estudante_id" required>
            <option value="">Selecione um estudante</option>

            <?php foreach ($estudantes as $estudante): ?>
                <option 
                    value="<?php echo $estudante->id; ?>"
                    <?php if ($estudante->id == $responsavel->estudante_id) echo 'selected'; ?>
                >
                    <?php echo htmlspecialchars($estudante->nome); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Nome do responsável:</label>
        <input 
            type="text" 
            name="nome" 
            value="<?php echo htmlspecialchars($responsavel->nome); ?>" 
            required
        >

        <br><br>

        <label>Telefone:</label>
        <input 
            type="text" 
            name="telefone" 
            value="<?php echo htmlspecialchars($responsavel->telefone); ?>" 
            required
        >

        <br><br>

        <label>Parentesco:</label>
        <input 
            type="text" 
            name="parentesco" 
            value="<?php echo htmlspecialchars($responsavel->parentesco); ?>" 
            required
        >

        <br><br>

        <button type="submit">Salvar alterações</button>
    </form>

    <br>
    <a href="pesquisar_responsavel.php">Cancelar</a>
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