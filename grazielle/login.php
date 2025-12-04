<?php
require_once 'includes/configuracao.php';
require_once 'includes/autenticacao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $senha = $_POST['senha'];
    
    if (loginUser($nome, $senha)) {
        header("Location: anotacao/");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}

if (isLoggedIn()) {
    header("Location: anotacao/");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acessar - Anotações</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h2><i class="fas fa-sign-in-alt"></i> Acessar</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nome">Nome do usuário ou Email</label>
                    <input type="text" id="nome" name="nome" required 
                           value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="senha" id="senha" name="senha" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Acessar</button>
            </form>

            <p class="auth-link">
                Não tem uma conta? <a href="cadastrar.php">Cadastre-se aqui</a>
            </p>
        </div>
    </div>
</body>
</html>