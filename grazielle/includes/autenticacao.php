<?php
require_once 'configuracao.php';

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id, nome, email FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function loginUser($nome, $senha) {
    $pdo = getDB();

    // Busca por nome OU email
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nome = ? OR email = ? LIMIT 1");
    $stmt->execute([$nome, $nome]);
    $usuarios = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($usuarios && password_verify($senha, $usuarios['senha'])) {
        $_SESSION['usuario_id'] = $usuarios['id'];
        $_SESSION['nome'] = $usuarios['nome'];
        return true;
    }
    return false;
}

function registerUser($nome, $email, $senha) {
    $pdo = getDB();

    // Verifica se nome OU email já existem
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nome = ? OR email = ?");
    $stmt->execute([$nome, $email]);

    if ($stmt->fetch()) {
        return false; // Já existe
    }

    // Cadastra usuário
    $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    return $stmt->execute([$nome, $email, $hashed_password]);
}

function logoutUser() {
    session_destroy();
    header("Location: ./login.php");
    exit();
}
?>
