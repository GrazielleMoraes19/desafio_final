<?php
require_once '../includes/configuracao.php';
require_once '../includes/autenticacao.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$usuarios = getCurrentUser();
$pdo = getDB();

// Get note data
$usuario_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM anotacoes WHERE id = ? AND usuario_id = ?");
$stmt->execute([$usiario_id, $usuarios['id']]);
$anotacoes = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$anotacoes) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($anotacoes['titulo']); ?> - Anotação</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="../" class="logo"><i class="fas fa-sticky-note"></i> Anotação</a>
                <nav class="nav-links">
                    <span>Bem-Vindo, <?php echo htmlspecialchars($usuarios['nome']); ?></span>
                    <a href="editar.php?id=<?php echo $anotacoes['id']; ?>" class="btn btn-primary">Editar</a>
                    <a href="index.php" class="btn btn-secondary">Voltar para as Anotações</a>
                    <a href="../sair.php" class="btn btn-secondary">Sair</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <article class="note-view" style="background-color: <?php echo $anotacoes['cor']; ?>">
            <?php if ($anotacoes['fixado']): ?>
                <div class="note-pinned"><i class="fas fa-thumbtack"></i> Fixado</div>
            <?php endif; ?>
            
            <header class="note-view-header">
                <h1><?php echo htmlspecialchars($anotacoes['titulo']); ?></h1>
                <div class="note-meta">
                    <?php if (!empty($anotacoes['categoria'])): ?>
                        <span class="category-tag"><?php echo htmlspecialchars($anotacoes['categoria']); ?></span>
                    <?php endif; ?>
                    <span class="note-date">
                        Criado: <?php echo date('M j, Y g:i A', strtotime($anotacoes['criado_em'])); ?>
                        <?php if ($anotacoes['criado_em'] != $anotacoes['atualizado_em']): ?>
                            <br>Atualizado: <?php echo date('M j, Y g:i A', strtotime($anotacoes['atualizado_em'])); ?>
                        <?php endif; ?>
                    </span>
                </div>
            </header>

            <div class="note-view-content">
                <?php echo nl2br(htmlspecialchars($anotacoes['conteudo'])); ?>
            </div>

            <div class="note-view-actions">
                <a href="editar.php?id=<?php echo $anotacoes['id']; ?>" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Editar Anotações
                </a>
                <a href="index.php" class="btn btn-secondary">Voltar para as Anotações</a>
            </div>
        </article>
    </div>

    <script src="../assets/script.js"></script>
</body>
</html>