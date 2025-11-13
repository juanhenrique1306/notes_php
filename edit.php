<?php
global $pdo;
require 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Busca a nota existente
$sql = "SELECT * FROM notas WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$nota = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$nota) {
    header("Location: index.php");
    exit;
}

// Atualiza a nota se o form for enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $conteudo = $_POST['conteudo'];

    $sql = "UPDATE notas SET titulo = :titulo, conteudo = :conteudo WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':titulo' => $titulo, ':conteudo' => $conteudo, ':id' => $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Anotação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h3>✏️ Editar Anotação</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" name="titulo" value="<?= htmlspecialchars($nota['titulo']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="conteudo" class="form-label">Conteúdo</label>
                    <textarea class="form-control" name="conteudo" rows="5" required><?= htmlspecialchars($nota['conteudo']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-success">Atualizar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>