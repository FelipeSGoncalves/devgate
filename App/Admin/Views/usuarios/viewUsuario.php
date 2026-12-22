<?php
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}

$user = $this->data['viewUser'][0] ?? null;
?>

<div class="criar-curso">
    <main>
        <h2> Detalhes do usuário </h2>
        <?php if ($user) : ?>
        <table class="sideways-table .table-holder ">
            <tr>
                <th>Nome Usuario</th>
                <td class='td-sideways'><?= e($user['nomeUsuario']) ?> </td>
            </tr>
            <tr>
                <th>Nome Completo</th>
                <td class='td-sideways'><?= e($user['nomeCompleto']) ?> </td>
            </tr>
            <tr>
                <th>E-mail</th>
                <td class='td-sideways'><?= e($user['email']) ?> </td>
            </tr>
            <tr>
                <th>Data de Nascimento</th>
                <td class='td-sideways'><?= e($user['dtNascimento']) ?> </td>
            </tr>
            <tr>
                <th>CPF</th>
                <td class='td-sideways'><?= e($user['cpf']) ?> </td>
            </tr>
            <tr>
                <th>Telefone</th>
                <td class='td-sideways'><?= e($user['telefone']) ?> </td>
            </tr>
            <tr>
                <th>ID</th>
                <td class='td-sideways'><?= e($user['idUsuario']) ?> </td>
            </tr>
            <tr>
                <th>Opções</th>
                <td class='td-sideways options'>
                    <a href='<?= URLADM ?>list-users/index'> Listar | </a>
                    <a href='<?= URLADM ?>edit-users/index/<?= e($user['idUsuario']) ?>'> Editar | </a>
                    <form method="POST" action="<?= URLADM ?>delete-usuario/index" onsubmit="return confirm('Deseja deletar este usuário? Essa ação não pode ser desfeita.')">
                        <?= \Core\Csrf::field() ?>
                        <input type="hidden" name="idUsuario" value="<?= e($user['idUsuario']) ?>">
                        <button type="submit">Deletar</button>
                    </form>
                </td>
            </tr>
        </table>
        <table>

            <!-- TABLE endereço WITH CSS -->
            <?php if (isset($user['idEndereco'])) : ?>
                <tr>
                    <th>ID Endereço</th>
                    <td class='td-sideways'><?= e($user['idEndereco']) ?> </td>
                </tr>
                <tr>
                    <th>CEP</th>
                    <td class='td-sideways'><?= e($user['cep']) ?> </td>
                </tr>
                <tr>
                    <th>Pais</th>
                    <td class='td-sideways'><?= e($user['pais']) ?> </td>
                </tr>
                <tr>
                    <th>Estado</th>
                    <td class='td-sideways'><?= e($user['estado']) ?> </td>
                </tr>
                <tr>
                    <th>Cidade</th>
                    <td class='td-sideways'><?= e($user['cidade']) ?> </td>
                </tr>
            <?php endif; ?>

            ID: <?= e($user['idUsuario']) ?> <br>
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

            <a href='<?= URLADM ?>list-users/index'> Listar </a><br>
            <a href='<?= URLADM ?>edit-users/index/<?= e($user['idUsuario']) ?>'> Editar </a><br>
        </table>
        <?php endif; ?>

    </main>

</div>
</div>
