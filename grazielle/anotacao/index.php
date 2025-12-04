<?php
require_once '../includes/configuracao.php';
require_once '../includes/autenticacao.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$usuarios = getCurrentUser();
$pdo = getDB();

// Handle search and filters
$search = $_GET['search'] ?? '';
$categoria = $_GET['categoria'] ?? '';

// Build query
$query = "SELECT * FROM anotacoes WHERE usuario_id = ?";
$params = [$usuarios['id']];

if (!empty($search)) {
    $query .= " AND (titulo LIKE ? OR conteudo LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($categoria)) {
    $query .= " AND categoria = ?";
    $params[] = $categoria;
}

$query .= " ORDER BY fixado DESC, atualizado_em DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$anotacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$category_stmt = $pdo->prepare("SELECT DISTINCT categoria FROM anotacoes WHERE usuario_id = ? AND categoria IS NOT NULL");
$category_stmt->execute([$usuarios['id']]);
$categories = $category_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Notas – Anotações</title>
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
                    <a href="criar.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nova Anotação
                    </a>
                    <a href="../sair.php" class="btn btn-secondary">Sair</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <h1>Minhas Anotações</h1>
        </div>

        <!-- Search and Filter -->
        <div class="filters">
            <form method="GET" class="search-form">
                <div class="search-box">
                    <input type="text" name="search" placeholder="pesquisar anotações..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </div>
                
                <select name="categoria" onchange="this.form.submit()">
                    <option value="">Todas as Categoriass</option>
                    <?php foreach ($categoria as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" 
                                <?php echo $categoria == $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <?php if (!empty($search) || !empty($categoria)): ?>
                    <a href="index.php" class="btn btn-secondary">Limpar Filtros</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Notes Grid -->
        <div class="notes-grid">
            <?php if (empty($anotacoes)): ?>
                <div class="empty-state">
                    <i class="fas fa-sticky-note"></i>
                    <h3>Nenhuma nota encontrada</h3>
                    <p><?php echo empty($search) ? 'Create your first note to get started!' : 'Try adjusting your search criteria'; ?></p>
                    <?php if (empty($search)): ?>
                        <a href="criar.php" class="btn btn-primary">Criar Nota</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php foreach ($anotacoes as $anotacoes): ?>
                    <div class="note-card" style="background-color: <?php echo $anotacoes['cor']; ?>">
                        <?php if ($anotacoes['fixado']): ?>
                            <div class="note-pinned"><i class="fas fa-thumbtack"></i></div>
                        <?php endif; ?>
                        
                        <div class="note-header">
                            <h3><?php echo htmlspecialchars($anotacoes['titulo']); ?></h3>
                            <div class="note-actions">
                                <a href="vizualizar.php?id=<?php echo $anotacoes['id']; ?>" class="btn-icon" titulo="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="editar.php?id=<?php echo $anotacoes['id']; ?>" class="btn-icon" titulo="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="apagar.php?id=<?php echo $anotacoes['id']; ?>" 
                                   class="btn-icon btn-danger" titulo="Delete" 
                                   onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>

                        <div class="note-content">
                            <?php echo nl2br(htmlspecialchars(substr($anotacoes['conteudo'], 0, 200))); ?>
                            <?php if (strlen($anotacoes['conteudo']) > 200): ?>...<?php endif; ?>
                        </div>

                        <?php if (!empty($anotacoes['categoria'])): ?>
                            <div class="note-category">
                                <span class="category-tag"><?php echo htmlspecialchars($anotacoes['categoria']); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="note-footer">
                            <small>Atualizado: <?php echo date('M j, Y g:i A', strtotime($anotacoes['updated_at'])); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/script.js"></script>
</body>
</html>