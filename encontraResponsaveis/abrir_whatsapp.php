<?php
require_once 'protect.php';
require_once 'classes/Database.php';
require_once 'classes/Crud.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: pesquisar_responsavel.php');
    exit;
}

$database = new Database();
$conn = $database->getConnection();

$crud = new Crud($conn);

$responsavel = $crud->buscarTelefoneResponsavel($id);

if (!$responsavel) {
    header('Location: pesquisar_responsavel.php');
    exit;
}

$telefone = preg_replace('/[^0-9]/', '', $responsavel->telefone);

if (strlen($telefone) === 11) {
    $telefone = '55' . $telefone;
}

header("Location: https://wa.me/$telefone");
exit;