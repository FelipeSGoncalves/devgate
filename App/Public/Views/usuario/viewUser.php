<h2> Detalhes do usuário </h2>
<?php
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}

$user = $this->data['viewUser'][0] ?? null;
?>
<?php if ($user) : ?>
    Nome usuário: <?= e($user['nomeUsuario']) ?> <br>
    Nome completo: <?= e($user['nomeCompleto']) ?> <br>
    Email: <?= e($user['email']) ?> <br>
    Data de nascimento: <?= e($user['dtNascimento']) ?> <br>
    CPF: <?= e($user['cpf']) ?> <br>
    Telefone: <?= e($user['telefone']) ?> <br> <br>

    <?php if (isset($user['idEndereco'])) : ?>
        <hr>
        Endereço do usuário <br><br>
        ID: <?= e($user['idEndereco']) ?> <br>
        CEP: <?= e($user['cep']) ?> <br>
        País: <?= e($user['pais']) ?> <br>
        Estado: <?= e($user['estado']) ?> <br>
        Cidade: <?= e($user['cidade']) ?> <br>
    <?php endif; ?>

    <a href='<?= URL ?>acesso-adm/index/'> Acesso ADM </a><br><br>
<?php endif; ?>
