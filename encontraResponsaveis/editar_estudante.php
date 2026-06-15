<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Salvar Estudante</title>
    <link rel="stylesheet" href="style.css">
</head>

<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: listar_estudantes.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $curso = trim($_POST['curso'] ?? '');
    $ano_ingresso = (int) ($_POST['ano_ingresso'] ?? 0);

    $crud->atualizarEstudante($id, $nome, $curso, $ano_ingresso);

    header('Location: listar_estudantes.php');
    exit;
}

$estudante = $crud->buscarEstudantePorId($id);

if (!$estudante) {
    header('Location: listar_estudantes.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudante</title>
</head>
<body>
    <div class="container">
<h2>Editar Estudante</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($estudante->id); ?>">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($estudante->nome); ?>" required>
    <br><br>

    <label>Curso:</label><br>
    <input type="text" name="curso" value="<?php echo htmlspecialchars($estudante->curso); ?>" required>
    <br><br>

    <label>Ano de ingresso:</label><br>
    <input type="number" name="ano_ingresso" value="<?php echo htmlspecialchars($estudante->ano_ingresso); ?>" required>
    <br><br>

    <button type="submit">Salvar alterações</button>
</form>

<br>
<a href="listar_estudantes.php">Cancelar</a>
    </div>
</body>
</html>