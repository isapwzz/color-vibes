<?php
$banco = "color-vibe";
$user  = "colorvibe";
$senha = "troque_esta_senha";

$hosts  = ["host.docker.internal", "mysql"];
$portas = [3306, 3307, 3310];

$pdo = null;
$ultimoErro = "";

foreach ($hosts as $host) {
    foreach ($portas as $porta) {
        $s = @fsockopen($host, $porta, $en, $es, 1);
        if (!$s) continue;
        fclose($s);
        try {
            $pdo = new PDO("mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4", $user, $senha, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            break 2;
        } catch (PDOException $e) {
            $ultimoErro = "$host:$porta => " . $e->getMessage();
        }
    }
}

if (!$pdo) {
    die("Erro de conexão: " . $ultimoErro);
}