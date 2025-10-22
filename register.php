<?php
session_start();
require_once 'includes/db.php';

$erro = '';
$sucesso = '';

if($_POST) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    
    if(empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Todos os campos são obrigatórios.';
    } elseif($senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem.';
    } elseif(strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        $usuarios = $db->getUsuarios();
        
        // Verificar se email já existe
        foreach($usuarios as $usuario) {
            if($usuario['email'] === $email) {
                $erro = 'Este e-mail já está cadastrado.';
                break;
            }
        }
        
        if(!$erro) {
            $novo_id = count($usuarios) + 1;
            $usuarios[] = [
                'id' => $novo_id,
                'nome' => $nome,
                'email' => $email,
                'senha' => password_hash($senha, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $db->saveUsuarios($usuarios);
            $sucesso = 'Cadastro realizado com sucesso! Faça login.';
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Cadastro</h4>
            </div>
            <div class="card-body">
                <?php if($erro): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                <?php if($sucesso): ?>
                    <div class="alert alert-success"><?= $sucesso ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" value="<?= $_POST['nome'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" value="<?= $_POST['email'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar Senha</label>
                        <input type="password" name="confirmar_senha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                    <a href="login.php" class="btn btn-link">Já tem conta? Faça login</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>