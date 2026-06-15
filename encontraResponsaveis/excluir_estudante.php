<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: listar_estudantes.php');
    exit;
}

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);
$crud->excluirEstudante($id);

header('Location: listar_estudantes.php');
exit;