<?php
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>
<?php foreach ($this->data['listAtividades'] as $atividade) : ?>
    <hr>
    ID: <?= e($atividade['idAtividade']) ?> <br>
    Nome da atividade: <?= e($atividade['nomeAtividade']) ?> <br>
    Descrição: <?= e($atividade['descricao']) ?> <br>
    Url: <?= e($atividade['url']) ?> <br>
    Id da aula: <?= e($atividade['idAula']) ?> <br>

    <a href='<?= URL ?>view-atividade/index/<?= e($atividade['idAtividade']) ?>'> Visualizar </a><br>
<?php endforeach; ?>
