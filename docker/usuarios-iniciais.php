<?php

/**
 * Troca os usuários de exemplo por dois: "admin" (administrador) e "estudante" (aluno). Uso, na pasta do projeto:
 *
 *   docker compose exec app php docker/usuarios-iniciais.php
 *
 * Os cursos são mantidos e passam para o admin. Usuários que não são de exemplo não são alterados.
 * As senhas são geradas na hora e aparecem na tela uma única vez.
 */

if (PHP_SAPI !== 'cli') {
    die("Erro: Página não encontrada!");
}

// Usuários que vêm em DATABASE/DevGate_backup: nomeUsuario => email
$exemplos = [
    'MarcelaDosGatos' => 'marcelaTurim@Gmail.com',
    'PhillHappy' => 'felipe@gmail.com',
    'DanDaniel' => 'daniel@Gmail.com',
    'Gabriel' => 'gabriel@gmail.com',
    'Jeffinho' => 'jeff@Gmail.com',
    'Cantu' => 'cantu@gmail.com',
    'Humberto' => 'humberto@gmail.com',
];

$novos = [
    'admin' => ['Administrador', 'admin@devgate.local', 'administrador'],
    'estudante' => ['Estudante Teste', 'estudante@devgate.local', 'aluno'],
];

$pdo = new PDO(
    'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
    getenv('DB_USER'),
    getenv('DB_PASS')
);

$pdo->beginTransaction();

$busca = $pdo->prepare('SELECT idUsuario, tipoUsuario FROM usuario WHERE nomeUsuario = ?');
$cria = $pdo->prepare(
    'INSERT INTO usuario (nomeCompleto, email, nomeUsuario, senha, dtNascimento, tipoUsuario, imagem, adms_user_sits)
     VALUES (?, ?, ?, ?, "2000-01-01", ?, "profileImg1.png", 1)'
);
$senhas = [];
$ids = [];
foreach ($novos as $nomeUsuario => [$nome, $email, $tipo]) {
    $busca->execute([$nomeUsuario]);
    $existente = $busca->fetch(PDO::FETCH_ASSOC);

    if ($existente && $existente['tipoUsuario'] !== $tipo) {
        $pdo->rollBack();
        fwrite(STDERR, "Já existe um usuário \"$nomeUsuario\" que não é $tipo. Nada foi alterado.\n");
        exit(1);
    }
    if ($existente) {
        $ids[$nomeUsuario] = $existente['idUsuario'];
        continue;
    }

    // Prefixo com letra maiúscula, minúscula e número, como o cadastro exige
    $senha = 'Dg1' . bin2hex(random_bytes(8));
    $cria->execute([$nome, $email, $nomeUsuario, password_hash($senha, PASSWORD_DEFAULT), $tipo]);
    $ids[$nomeUsuario] = $pdo->lastInsertId();
    $senhas[$nomeUsuario] = $senha;
}

$exemplo = $pdo->prepare('SELECT idUsuario, endereco FROM usuario WHERE nomeUsuario = ? AND email = ?');
$apagados = 0;
foreach ($exemplos as $nomeUsuario => $email) {
    $exemplo->execute([$nomeUsuario, $email]);
    $usuario = $exemplo->fetch(PDO::FETCH_ASSOC);
    if (!$usuario) {
        continue;
    }

    $pdo->prepare('UPDATE curso SET idResponsavel = ? WHERE idResponsavel = ?')->execute([$ids['admin'], $usuario['idUsuario']]);
    $pdo->prepare('DELETE FROM usuario_has_curso WHERE usuario_idUsuario = ?')->execute([$usuario['idUsuario']]);
    $pdo->prepare('DELETE FROM usuario WHERE idUsuario = ?')->execute([$usuario['idUsuario']]);
    if ($usuario['endereco'] !== null) {
        $pdo->prepare('DELETE FROM endereco WHERE idEndereco = ?')->execute([$usuario['endereco']]);
    }
    $apagados++;
}

$pdo->commit();

echo "Usuários de exemplo apagados: $apagados\n";
foreach (array_keys($novos) as $nomeUsuario) {
    echo str_pad($nomeUsuario, 12) . ($senhas[$nomeUsuario] ?? '(já existia, senha mantida)') . "\n";
}
