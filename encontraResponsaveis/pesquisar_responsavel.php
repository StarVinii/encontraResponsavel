<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$termo = trim($_GET['pesquisa'] ?? '');

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);

if ($termo !== '') {
    $responsaveis = $crud->pesquisarResponsaveis($termo);
} else {
    $responsaveis = $crud->listarResponsaveis();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pesquisar Responsável</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Pesquisar Responsável</h2>

    <form method="GET">
        <input 
            type="text" 
            name="pesquisa" 
            placeholder="Digite nome do responsável, telefone, parentesco ou estudante"
            value="<?php echo htmlspecialchars($termo); ?>"
        >

        <button type="submit">Pesquisar</button>
    </form>

    <hr>

    <?php if (empty($responsaveis)): ?>
        <p>Nenhum responsável encontrado.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Responsável</th>
                <th>Telefone</th>
                <th>Parentesco</th>
                <th>Estudante</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($responsaveis as $responsavel): ?>
                <tr>
                    <td><?php echo htmlspecialchars($responsavel->id); ?></td>
                    <td><?php echo htmlspecialchars($responsavel->nome); ?></td>
                    <td><?php echo htmlspecialchars($responsavel->telefone); ?></td>
                    <td><?php echo htmlspecialchars($responsavel->parentesco); ?></td>
                    <td><?php echo htmlspecialchars($responsavel->estudante_nome); ?></td>
                    
            <td class="acoes">
<a class="btn btn-laranja"
href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $responsavel->telefone); ?>"
target="_blank">
    WhatsApp
</a>
<a class="btn" href="editar_responsavel.php?id=<?php echo $responsavel->id; ?>">
        Editar
</a>
<a class="btn btn-danger" href="excluir_responsavel.php?id=<?php echo $responsavel->id; ?>"
       onclick="return confirm('Tem certeza que deseja excluir este responsável?');">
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