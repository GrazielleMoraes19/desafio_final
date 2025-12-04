<?php
require_once '../includes/configuracao.php';
require_once '../includes/autenticacao.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$usuarios = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']??'');
    $conteudo = trim($_POST['conteudo']??'');
    $categoria = trim($_POST['categoria']??'');
    $cor = $_POST['cor'] ?? '#ffffff';
    $fixado = isset($_POST['fixado']) ? 1 : 0;

    if (!empty($titulo)) {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT INTO anotacoes (usuario_id, titulo, conteudo, categoria, cor, fixado) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$usuarios['id'], $titulo, $conteudo, $categoria, $cor, $fixado])) {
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
    <title>Criar Nota – Anotações</title>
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
            <h1>Nova anotação</h1>
        </div>

        <form method="POST" class="note-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="titilo">Titulo *</label>
                    <input type="text" id="titulo" name="titulo" required 
                           value="<?php echo isset($_POST['titulo']) ? htmlspecialchars($_POST['titulo']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="categoria">Categoria</label>
                    <input type="text" id="categoria" name="categoria" list="categories"
                           value="<?php echo isset($_POST['categoria']) ? htmlspecialchars($_POST['categoria']) : ''; ?>">
                    <datalist id="categories">
                        <option value="Profissional">
                        <option value="Trabalho">
                        <option value="Ideias">
                        <option value="Para fazer">
                        <option value="Estudar">
                    </datalist>
                </div>
            </div>

            <div class="form-group">
                <label for="content">Conteúdo</label>
                <textarea id="content" name="content" rows="15" 
                          placeholder="Start typing your note here..."><?php echo isset($_POST['conteudo']) ? htmlspecialchars($_POST['conteudo']) : ''; ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="fixado" value="1" 
                               <?php echo isset($_POST['fixado']) ? 'checked' : ''; ?>>
                        <span class="checkmark"></span>
                        Fixar esta nota
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Criar Anotação
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="../assets/script.js"></script>
</body>
</html>