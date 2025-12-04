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
$anotacao_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM anotacoes WHERE id = ? AND usuario_id = ?");
$stmt->execute([$anotacao_id, $usuarios['id']]);
$anotacoes = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$anotacoes) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $conteudo = trim($_POST['conteudo']);
    $categoria = trim($_POST['categoria']);
    $cor = $_POST['cor'] ?? '#ffffff';
    $fixado = isset($_POST['fixado']) ? 1 : 0;

    if (!empty($titulo)) {
        $stmt = $pdo->prepare("UPDATE anotacoes SET titulo = ?, conteudo = ?, categoria = ?, cor = ?, fixado = ? WHERE id = ? AND usuario_id = ?");
        
        if ($stmt->execute([$titulo, $conteudo, $categoria, $cor, $fixado, $anotacao_id, $usuarios['id']])) {
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Nota – Anotações</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="../" class="logo"><i class="fas fa-sticky-note"></i> Anotações</a>
                <nav class="nav-links">
                    <span>Bem-Vindo, <?php echo htmlspecialchars($usuarios['nome']); ?></span>
                    <a href="index.php" class="btn btn-secondary">Voltar para as Notas</a>
                    <a href="../sair.php" class="btn btn-secondary">Sair</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="form-header">
            <h1>Editar Anoação</h1>
        </div>

        <form method="POST" class="note-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="titulo">Titulo *</label>
                    <input type="text" id="titulo" name="titulo" required 
                           value="<?php echo htmlspecialchars($anotacoes['titulo']); ?>">
                </div>

                <div class="form-group">
                    <label for="categoria">Categoria</label>
                    <input type="text" id="categoria" name="categoria" list="categories"
                           value="<?php echo htmlspecialchars($anotacoes['categoria']); ?>">
                    <datalist id="categories">
                        <option value="Personal">
                        <option value="Work">
                        <option value="Ideas">
                        <option value="To-Do">
                        <option value="Study">
                    </datalist>
                </div>
            </div>

            <div class="form-group">
                <label for="conteudo">Conteúdo</label>
                <textarea id="conteudo" name="conteudo" rows="15"><?php echo htmlspecialchars($anotacoes['conteudo']); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="fixado" value="1" 
                               <?php echo $anotacoes['fixado'] ? 'checked' : ''; ?>>
                        <span class="checkmark"></span>
                        Fixar esta nota
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Atualizar Nota
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="../assets/script.js"></script>
</body>
</html>