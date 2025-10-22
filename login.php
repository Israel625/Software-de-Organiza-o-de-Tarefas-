<?php
session_start();
require_once 'includes/db.php';

if(isset($_SESSION['usuario_id'])) {
    header('Location: tarefas/listar.php');
    exit;
}

$erro = '';

if($_POST) {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    
    if(empty($email) || empty($senha)) {
        $erro = 'E-mail e senha são obrigatórios.';
    } else {
        $usuarios = $db->getUsuarios();
        $usuario_encontrado = null;
        
        foreach($usuarios as $usuario) {
            if($usuario['email'] === $email) {
                $usuario_encontrado = $usuario;
                break;
            }
        }
        
        if($usuario_encontrado && password_verify($senha, $usuario_encontrado['senha'])) {
            $_SESSION['usuario_id'] = $usuario_encontrado['id'];
            $_SESSION['usuario_nome'] = $usuario_encontrado['nome'];
            header('Location: tarefas/listar.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Login</h4>
            </div>
            <div class="card-body">
                <?php if($erro): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" value="<?= $_POST['email'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Entrar</button>
                    <a href="register.php" class="btn btn-link">Não tem conta? Cadastre-se</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>