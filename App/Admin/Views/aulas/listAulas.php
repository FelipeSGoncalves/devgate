<?php
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>
<a href='<?= URLADM ?>cadastro-aula/index/<?= e($this->data['viewCurso']) ?>'> Cadastrar nova Aula </a><br><br>

<?php // VER COMO VAI FICAR ESSA EXIBIÇÃO DOS CURSOS ?>

<?php foreach ($this->data['listAulas'] as $aula) : ?>
    <hr>
    ID: <?= e($aula['idAula']) ?> <br>
    Nome do curso: <?= e($aula['nomeAula']) ?> <br>
    Descrição: <?= sanitize_html($aula['descricao']) ?> <br>
    Descrição: <?= e($aula['idCurso']) ?> <br>

    <a href='<?= URLADM ?>view-aula/index/<?= e($aula['idAula']) ?>'> Visualizar </a><br>
<?php endforeach; ?>
