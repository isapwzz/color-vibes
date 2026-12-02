<?php
require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nome     = trim($_POST["nome"] ?? "");
$email    = trim($_POST["email"] ?? "");
$mensagem = trim($_POST["mensagem"] ?? "");

if ($nome === "" || $mensagem === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?erro=1#cadastro");
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, mensagem) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $email, $mensagem]);
header("Location: obrigado.php");} catch (PDOException $e) {
    header("Location: index.php?erro=1#cadastro");
}
exit;