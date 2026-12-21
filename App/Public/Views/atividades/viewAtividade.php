<?php
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}

$atividade = $this->data['viewAtividade'][0] ?? null;
?>
<h2> Detalhes da atividade <?= e($atividade['nomeAtividade'] ?? '') ?> </h2>

<?php if ($atividade) : ?>
    <form method="POST" action="<?= URLADM ?>delete-atividade/index/<?= e($atividade['idAtividade']) ?>" onsubmit="return confirm('Deseja excluir esta atividade?')">
        <?= \Core\Csrf::field() ?>
        <input type="hidden" name="idAtividade" value="<?= e($atividade['idAtividade']) ?>">
        <button type="submit">Deletar</button>
    </form><br>
<?php endif; ?>

<hr>

<?php if ($atividade) : ?>
    ID: <?= e($atividade['idAtividade']) ?> <br>
    Nome da aula: <?= e($atividade['nomeAtividade']) ?> <br>
    Descrição: <?= e($atividade['descricao']) ?> <br>
    Atividade: <?= e($atividade['url']) ?> <br>
    iD do curso: <?= e($atividade['idAula']) ?> <br> <br>

    <?php if ($atividade['tipoAtividade'] == 'videoAula') : ?>
        <iframe width="560" height="315" src="<?= safe_url($atividade['url']) ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-white;
        encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    <?php endif; ?>
<?php endif; ?>
