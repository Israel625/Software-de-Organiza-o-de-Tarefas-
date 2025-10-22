<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Sistema de Tarefas</a>
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text me-3">Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
                    <a class="nav-link" href="logout.php">Sair</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container mt-4">