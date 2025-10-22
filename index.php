<?php
session_start();
require_once 'includes/db.php';

if(isset($_SESSION['usuario_id'])) {
    header('Location: tarefas/listar.php');
    exit;
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Bem-vindo ao Sistema de Tarefas</h4>
            </div>
            <div class="card-body text-center">
                <p>Organize suas tarefas de forma simples e eficiente.</p>
                <a href="login.php" class="btn btn-primary me-2">Entrar</a>
                <a href="register.php" class="btn btn-outline-primary">Cadastrar</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>