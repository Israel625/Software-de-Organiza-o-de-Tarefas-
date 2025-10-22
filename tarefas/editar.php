<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$id = (int)$_GET['id'];
$erro = '';

$tarefas = $db->getTarefas();
$tarefa = null;
foreach($tarefas as $t) {
    if($t['id'] == $id && $t['usuario_id'] == $_SESSION['usuario_id']) {
        $tarefa = $t;
        break;
    }
}

if(!$tarefa) {
    header('Location: listar.php');
    exit;
}

if($_POST) {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $data_limite = $_POST['data_limite'] ?: null;
    
    if(empty($titulo)) {
        $erro = 'O título é obrigatório.';
    } else {
        $tarefas = $db->getTarefas();
        foreach($tarefas as &$t) {
            if($t['id'] == $id && $t['usuario_id'] == $_SESSION['usuario_id']) {
                $t['titulo'] = $titulo;
                $t['descricao'] = $descricao;
                $t['data_limite'] = $data_limite;
                break;
            }
        }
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
                <h4 class="mb-0">Editar Tarefa</h4>
            </div>
            <div class="card-body">
                <?php if($erro): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($_POST['titulo'] ?? $tarefa['titulo']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="4"><?= htmlspecialchars($_POST['descricao'] ?? $tarefa['descricao']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Data Limite</label>
                        <input type="date" name="data_limite" class="form-control" value="<?= $_POST['data_limite'] ?? $tarefa['data_limite'] ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>