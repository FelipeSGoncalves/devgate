<?php

/**
 * Troca a senha dos usuários direto no banco. Uso, na pasta do projeto:
 *
 *   docker compose exec app php docker/definir-senha.php MarcelaDosGatos
 *   docker compose exec app php docker/definir-senha.php --todos
 *
 * Gera uma senha aleatória para cada usuário e mostra na tela uma única vez.
 */

if (PHP_SAPI !== 'cli') {
    die("Erro: Página não encontrada!");
}

$alvo = $argv[1] ?? '';
if ($alvo === '') {
    fwrite(STDERR, "Uso: php docker/definir-senha.php <nomeUsuario | --todos>\n");
    exit(1);
}

$pdo = new PDO(
    'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
    getenv('DB_USER'),
    getenv('DB_PASS')
);

if ($alvo === '--todos') {
    $busca = $pdo->query('SELECT idUsuario, nomeUsuario, tipoUsuario FROM usuario ORDER BY idUsuario');
} else {
    $busca = $pdo->prepare('SELECT idUsuario, nomeUsuario, tipoUsuario FROM usuario WHERE nomeUsuario = ?');
    $busca->execute([$alvo]);
}
$usuarios = $busca->fetchAll(PDO::FETCH_ASSOC);

if (!$usuarios) {
    fwrite(STDERR, "Usuário não encontrado: $alvo\n");
    exit(1);
}

$atualiza = $pdo->prepare('UPDATE usuario SET senha = ?, recoverPass = NULL WHERE idUsuario = ?');
foreach ($usuarios as $usuario) {
    // Prefixo com letra maiúscula, minúscula e número, como o cadastro exige
    $senha = 'Dg1' . bin2hex(random_bytes(8));
    $atualiza->execute([password_hash($senha, PASSWORD_DEFAULT), $usuario['idUsuario']]);
    echo str_pad($usuario['nomeUsuario'], 20) . str_pad($usuario['tipoUsuario'], 16) . $senha . "\n";
}
