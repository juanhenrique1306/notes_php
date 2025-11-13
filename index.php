<?php
global $pdo;
require 'config.php';

// Busca todas as notas ordenadas pela mais recente
$sql = "SELECT * FROM notas ORDER BY id DESC";
$stmt = $pdo->query($sql);
$notas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Anotações</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📒 Minhas Anotações</h1>
        <a href="create.php" class="btn btn-primary btn-lg">Criar Nota</a>
    </div>

    <div class="row">
        <?php foreach ($notas as $nota): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($nota['titulo']) ?></h5>
                        <p class="card-text"><?= nl2br(htmlspecialchars($nota['conteudo'])) ?></p>
                        <small class="text-muted">Criado em: <?= date('d/m/Y H:i', strtotime($nota['data_criacao'])) ?></small>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-end gap-2">
                        <a href="edit.php?id=<?= $nota['id'] ?>" class="btn btn-sm btn-warning">Editar</a>

                        <a href="delete.php?id=<?= $nota['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>