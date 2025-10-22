<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$filtro = $_GET['filtro'] ?? 'todas';
$where = "WHERE usuario_id = ?";
$params = [$_SESSION['usuario_id']];

if($filtro === 'pendentes') {
    $where .= " AND concluida = 0";
} elseif($filtro === 'concluidas') {
    $where .= " AND concluida = 1";
}

$todas_tarefas = $db->getTarefas();
$tarefas = array_filter($todas_tarefas, function($tarefa) use ($filtro) {
    if($tarefa['usuario_id'] != $_SESSION['usuario_id']) return false;
    if($filtro === 'pendentes') return !$tarefa['concluida'];
    if($filtro === 'concluidas') return $tarefa['concluida'];
    return true;
});
$tarefas = array_reverse($tarefas);

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Minhas Tarefas</h2>
    <a href="criar.php" class="btn btn-success">Nova Tarefa</a>
</div>

<div class="mb-3">
    <div class="btn-group" role="group">
        <a href="?filtro=todas" class="btn <?= $filtro === 'todas' ? 'btn-primary' : 'btn-outline-primary' ?>">Todas</a>
        <a href="?filtro=pendentes" class="btn <?= $filtro === 'pendentes' ? 'btn-primary' : 'btn-outline-primary' ?>">Pendentes</a>
        <a href="?filtro=concluidas" class="btn <?= $filtro === 'concluidas' ? 'btn-primary' : 'btn-outline-primary' ?>">Concluídas</a>
    </div>
</div>

<?php if(empty($tarefas)): ?>
    <div class="alert alert-info">Nenhuma tarefa encontrada.</div>
<?php else: ?>
    <?php foreach($tarefas as $tarefa): ?>
        <?php
        $classe_card = '';
        $status_prazo = '';
        
        if($tarefa['data_limite']) {
            $hoje = new DateTime();
            $prazo = new DateTime($tarefa['data_limite']);
            $diff = $hoje->diff($prazo);
            
            if($prazo < $hoje && !$tarefa['concluida']) {
                $classe_card = 'task-overdue';
                $status_prazo = '<small class="text-danger">Atrasada</small>';
            } elseif($diff->days <= 2 && !$tarefa['concluida']) {
                $classe_card = 'task-due-soon';
                $status_prazo = '<small class="text-warning">Vence em ' . $diff->days . ' dia(s)</small>';
            }
        }
        ?>
        
        <div class="card mb-3 <?= $classe_card ?>">
            <div class="card-body <?= $tarefa['concluida'] ? 'task-completed' : '' ?>">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h5 class="card-title"><?= htmlspecialchars($tarefa['titulo']) ?></h5>
                        <?php if($tarefa['descricao']): ?>
                            <p class="card-text"><?= nl2br(htmlspecialchars($tarefa['descricao'])) ?></p>
                        <?php endif; ?>
                        <?php if($tarefa['data_limite']): ?>
                            <p class="card-text">
                                <small class="text-muted">Prazo: <?= date('d/m/Y', strtotime($tarefa['data_limite'])) ?></small>
                                <?= $status_prazo ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="ms-3">
                        <?php if(!$tarefa['concluida']): ?>
                            <a href="?id=<?= $tarefa['id'] ?>&acao=concluir&filtro=<?= $filtro ?>" class="btn btn-success btn-sm">Concluir</a>
                        <?php else: ?>
                            <a href="?id=<?= $tarefa['id'] ?>&acao=reabrir&filtro=<?= $filtro ?>" class="btn btn-warning btn-sm">Reabrir</a>
                        <?php endif; ?>
                        <a href="editar.php?id=<?= $tarefa['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                        <a href="excluir.php?id=<?= $tarefa['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php
if(isset($_GET['acao']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $acao = $_GET['acao'];
    
    $tarefas = $db->getTarefas();
    foreach($tarefas as &$tarefa) {
        if($tarefa['id'] == $id && $tarefa['usuario_id'] == $_SESSION['usuario_id']) {
            if($acao === 'concluir') {
                $tarefa['concluida'] = true;
            } elseif($acao === 'reabrir') {
                $tarefa['concluida'] = false;
            }
            break;
        }
    }
    $db->saveTarefas($tarefas);
    
    header("Location: listar.php?filtro=" . ($_GET['filtro'] ?? 'todas'));
    exit;
}
?>

<?php include '../includes/footer.php'; ?>