<?php
require_once '../includes/configuracao.php';
require_once '../includes/autenicacai.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$usuarios = getCurrentUser();
$pdo = getDB();

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM anotacoes WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$_GET['id'], $usuarios['id']]);
}

header("Location: index.php");
exit();
?>