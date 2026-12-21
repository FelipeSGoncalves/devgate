<?php
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>
<?php foreach ($this->data['listAulas'] as $aula) : ?>
    <hr>
    ID: <?= e($aula['idAula']) ?> <br>
    Nome do curso: <?= e($aula['nomeAula']) ?> <br>
    Descrição: <?= sanitize_html($aula['descricao']) ?> <br>
    Descrição: <?= e($aula['idCurso']) ?> <br>

    <?php // Check if the current class has been watched ?>
    <input type='checkbox' class='checkbox-visualizada' data-id-aula='<?= e($aula['idAula']) ?>' <?= in_array($aula['idAula'], $this->data['aulasAssistidas']) ? 'checked' : '' ?>> Visualizada

    <a href='<?= URL ?>view-aula/index/<?= e($aula['idAula']) ?>'> Visualizar </a><br>
<?php endforeach; ?>
