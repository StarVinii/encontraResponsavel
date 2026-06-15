<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$termo = trim($_GET['pesquisa'] ?? '');

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);

if ($termo !== '') {
    $estudantes = $crud->pesquisarEstudantes($termo);
} else {
    $estudantes = $crud->listarEstudantes();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pesquisar Estudante</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
<h2>Pesquisar Estudante</h2>

<form method="GET">
    <input 
        type="text" 
        name="pesquisa" 
        placeholder="Digite nome, curso ou ano"
        value="<?php echo htmlspecialchars($termo); ?>"
    >

    <button type="submit">Pesquisar</button>
</form>

<hr>

<?php if (empty($estudantes)): ?>
    <p>Nenhum estudante encontrado.</p>
<?php else: ?>
    <table border="1" cellpadding="8" style="width: 100%; text-align:center;">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Curso</th>
            <th>Ano de ingresso</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($estudantes as $estudante): ?>
            <tr>
                <td><?php echo htmlspecialchars($estudante->id); ?></td>
                <td><?php echo htmlspecialchars($estudante->nome); ?></td>
                <td><?php echo htmlspecialchars($estudante->curso); ?></td>
                <td><?php echo htmlspecialchars($estudante->ano_ingresso); ?></td>
                
                <td>
        <a class= "btn" href="editar_estudante.php?id=<?php echo $estudante->id; ?>">
            Editar
        </a>      
        |
        <a class= "btn btn-danger" href="excluir_estudante.php?id=<?php echo $estudante->id; ?>"
           onclick="return confirm('Tem certeza que deseja excluir este estudante?');">
            Excluir
        </a>
    </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<br>
<a href="dashboard.php">Voltar ao Painel</a>
        </div>
</body>
</html>