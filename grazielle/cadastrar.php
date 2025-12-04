<?php
require_once 'includes/configuracao.php';
require_once 'includes/autenticacao.php';

// Redireciona se já estiver logado (deve ser a primeira verificação)
if (isLoggedIn()) {
    // CORRIGIDO: Redireciona para o caminho correto ('anotacoes/')
    header("Location: anotacoes/index.php"); 
    exit();
}

// Inicializa variáveis com '??' para evitar warnings caso o formulário não tenha sido enviado
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$confirmar_senha = $_POST['confirmar_senha'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CORRIGIDO: As variáveis $nome_de_usuario, $email, $senha foram definidas corretamente acima com '??'
    
    // CORRIGIDO: Usando as variáveis CORRETAS em português
    if (empty($nome) || empty($email) || empty($senha)) { 
        $errors[] = "Todos os campos são obrigatórios"; // Traduzido o erro
    }
    
    // CORRIGIDO: Usando a variável CORRETA em português
    if ($senha !== $confirmar_senha) { 
        $errors[] = "As senhas não coincidem"; // Traduzido o erro
    }
    
    // CORRIGIDO: Usando a variável CORRETA em português
    if (strlen($senha) < 6) { 
        $errors[] = "A senha deve ter pelo menos 6 caracteres"; // Traduzido o erro
    }
    
    if (empty($errors)) {
        // CORRIGIDO: Passando as variáveis CORRETAS em português para a função
        if (registerUser($nome, $email, $senha)) { 
            $_SESSION['success'] = "Registro bem-sucedido! Por favor, faça login.";
            header("Location: login.php");
            exit();
        } else {
            $errors[] = "Nome de usuário ou email já existe"; // Traduzido o erro
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Anotações</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h2><i class="fas fa-user-plus"></i> Registro</h2>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nome">Nome de Usuário</label>
                    <input type="text" id="nome" name="nome" required 
                           value="<?php echo htmlspecialchars($nome); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>
                </div>

                <div class="form-group">
                    <label for="confirmar_senha">Confirmar Senha</label> 
                    <input type="password" id="confirmar_senha" name="confirmar_senha" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Registrar</button>
            </form>

            <p class="auth-link">
                Já tem uma conta? <a href="login.php">Faça Login Aqui</a>
            </p>
        </div>
    </div>
</body>
</html>