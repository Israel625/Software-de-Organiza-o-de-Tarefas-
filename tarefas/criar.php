<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$erro = '';
$sucesso = '';

if($_POST) {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $data_limite = $_POST['data_limite'] ?: null;
    
    if(empty($titulo)) {
        $erro = 'O título é obrigatório.';
    } else {
        $tarefas = $db->getTarefas();
        $novo_id = count($tarefas) + 1;
        
        $tarefas[] = [
            'id' => $novo_id,
            'usuario_id' => $_SESSION['usuario_id'],
            'titulo' => $titulo,
            'descricao' => $descricao,
            'data_limite' => $data_limite,
            'concluida' => false,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $db->saveTarefas($tarefas);
        header('Location: listar.php');
        exit;
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Nova Tarefa</h4>
            </div>
            <div class="card-body">
                <?php if($erro): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" name="titulo" class="form-control" value="<?= $_POST['titulo'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="4"><?= $_POST['descricao'] ?? '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Data Limite</label>
                        <input type="date" name="data_limite" class="form-control" value="<?= $_POST['data_limite'] ?? '' ?>">
                    </div>
                    <button type="submit" class="btn btn-success">Criar Tarefa</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>