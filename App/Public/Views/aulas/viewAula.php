<?php
$aula = $this->data['viewAula'][0] ?? null;
?>
<h2><?= e($aula['nomeAula'] ?? '') ?></h2>

<?php if ($aula) : ?>
    <a href='<?= URL ?>list-atividades/index/<?= e($aula['idAula']) ?>'> Ver atividades </a><br><br>
<?php endif; ?>

<?php
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>
<hr>

<?php if ($aula) : ?>
    ID: <?= e($aula['idAula']) ?> <br>
    Nome da aula: <?= e($aula['nomeAula']) ?> <br>
    Descrição: <?= sanitize_html($aula['descricao']) ?> <br>
    iD do curso: <?= e($aula['idCurso']) ?> <br>
<?php endif; ?>
