<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$id = (int)$_GET['id'];

$tarefas = $db->getTarefas();
$tarefas = array_filter($tarefas, function($tarefa) use ($id) {
    return !($tarefa['id'] == $id && $tarefa['usuario_id'] == $_SESSION['usuario_id']);
});
$db->saveTarefas(array_values($tarefas));

header('Location: listar.php');
exit;
?>