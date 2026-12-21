<?php
if (isset($this->data['viewAula'])) {
    $aulaInfo = $this->data['viewAula'][0];
}
?>

<div class="main-criar-aula">
    <div class="titulo">
        <h1>Visualização Aula</h1>
        <p></p>
    </div>

    <div class="curso-shower">
        <div class="txt-wrap">
            <p class="titulo-curso"><?= e($aulaInfo['nomeAula']) ?></p>
            <p class="subtitulo-curso"><?= sanitize_html($aulaInfo['descricao']) ?>
            <p>
            <div class="btns-aula">
                <div class="btn-aula" title="Editar curso" id="edit-aula">
                    <span class="material-symbols-sharp"> edit_document </span>
                    <p>
                        Editar
                    </p>
                </div>

                <div class="btn-aula btn-criar-aula btn-aula-p" title="Criar Atividades">
                    <span class="material-symbols-sharp"> add_circle </span>
                    <p class="btn-criar-aula btn-aula-p">Criar Atividades</p>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($this->data['listAtividades'])) { ?>



        <div class="aulas-wrapper">
            <?php foreach ($this->data['listAtividades'] as $atividade) : ?>
                <div class="aula" onclick="viewAtividade(<?= (int) $atividade['idAtividade'] ?>)">
                    <p class="titulo-curso">
                        <?= e($atividade['nomeAtividade']) ?>
                    </p>
                    <p class="subtitulo-curso">
                        <?= e($atividade['descricao']) ?>
                    </p>

                    <div class="btn-atv">
                        <form method="POST" action="<?= URLADM ?>delete-atividade/index/<?= e($atividade['idAtividade']) ?>" onclick="event.stopPropagation()" onsubmit="return confirm('Deseja excluir esta atividade?')">
                            <?= \Core\Csrf::field() ?>
                            <input type="hidden" name="idAtividade" value="<?= e($atividade['idAtividade']) ?>">
                            <button type="submit" title="Excluir atividade" style="background: none; border: none; padding: 0; color: inherit; cursor: pointer;">
                                <span class="material-symbols-sharp"> delete </span>
                            </button>
                        </form>

                    </div>
                </div>

            <?php endforeach; ?>
        </div>
    <?php }

    if (isset($_SESSION['msg'])) {
        echo $_SESSION['msg'];
        unset($_SESSION['msg']);
    } ?>

    <!-- MODAL PARA EDIÇÃO DA AULA -->
    <div id="modal-editAula" class="modal">
        <div class="modal-content">
            <div class="modal-body">
                <span class="close-btn" id="close-editAula">&times;</span>
                <h2 class="titulo-form">Edição da Aula</h2>
                <div class="cadastro-curso">

                    <div class="gn-form">
                        <form method="POST" action="<?= URLADM ?>edit-aula/index/<?= e($aulaInfo['idAula']) ?>">
                            <?= \Core\Csrf::field() ?>

                            <div class="inputBox" for="name">
                                <p class="txt-title">Nome da Aula</p>
                                <input type="text" placeholder="" name="nomeAula" id="name" value="<?= e($aulaInfo['nomeAula']) ?>" required="required" />
                                <i></i>
                            </div>

                            <div class="text-editor">
                                <p class="txt-title">Descrição</p>
                                <p class="descricao">
                                    Descrição de como sera desenvolvida as atividades. Assim
                                    como sobre a dinamica das mesmas
                                </p>
                                <br>

                                <textarea placeholder="Descrição" name="descricao" id="editor" value="" required="required" maxlength="512">
                                        <?= e($aulaInfo['descricao']) ?>
                                </textarea>
                                <br>
                            </div>

                            <input type="hidden" placeholder="" name="idAula" id="name" value="<?= e($aulaInfo['idAula']) ?>" required="required" />

                            <input type="submit" class="submit-btn" name="EditAula" value="Editar Aula"></input>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE CRIAÇÂO DE ATIVIDADE -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-body">
                <span class="close-btn" id="close-atv">&times;</span>
                <h2 class="titulo-form">Criação de Atividade</h2>
                <div class="cadastro-curso">

                    <div class="gn-form">

                        <!-- Formulário de criação de atividades -->
                        <form action="<?= URLADM ?>cadastro-atividade/index/<?= e($aulaInfo['idAula']) ?>" method="POST" enctype="multipart/form-data">
                            <?= \Core\Csrf::field() ?>
                            <?php
                            $nomeAtividade = "";
                            if (isset($valueForm['nomeAtividade'])) {
                                $nomeAtividade = $valueForm['nomeAtividade'];
                            }
                            ?>
                            <div class="inputBox">
                                <p class="txt-title">Nome da Atividade</p>

                                <input type="text" placeholder="Nome da atividade" name="nomeAtividade" id="name" value="<?= e($nomeAtividade) ?>" required="required" />

                                <i></i>
                            </div>

                            <?php
                            $descricao = "";
                            if (isset($valueForm['descricao'])) {
                                $descricao = $valueForm['descricao'];
                            }
                            ?>
                            <div class="inputBox">
                                <p class="txt-title">Descrição</p>
                                <p class="descricao">Descrição sobre o conteudo</p>

                                <input type="descricao" placeholder="Descrição" name="descricao" id="descricao" value="<?= e($descricao) ?>" required="required" />

                                <i></i>
                            </div>

                            <?php
                            $tipoAtividade = "";
                            if (isset($valueForm['tipoAtividade'])) {
                                $tipoAtividade = $valueForm['tipoAtividade'];
                            }
                            ?>

                            <label class="select-box" for="tipoAtividade">
                                <p class="txt-title">Tipo de Atividade</p>
                                <p class="descricao">Selecione qual tipo de atividade deseja criar</p>

                                <select name="tipoAtividade" id="tipoAtividade">
                                    <option class="firs-opt" disabled selected value>
                                        <p>
                                            Selecione o tipo da atividade
                                        </p>
                                        <p>▼</p>
                                    </option>

                                    <option value="videoAula">Vídeo </option>
                                    <option value="materialApoio">
                                        Material de apoio / texto
                                    </option>
                                    <option value="projeto">Proposta de projeto</option>
                                </select>
                                <i></i>
                            </label>

                            <?php
                            $url = "";
                            if (isset($valueForm['url'])) {
                                $url = $valueForm['url'];
                            }
                            ?>
                            <p class="descricao " id="instrucao-input"></p>
                            <p id="file-label-atividade" style="color: #41f1b6;"> </p>


                            <!-- Antigo -->
                            <!-- 
                            <div class="inputBox" id="input-1" style="display: none;">
                                <p class="descricao"></p>
                                <input type="text" id="campo-input" name="url" class="url_atividade" value="<?= e($url) ?>" />
                                <i></i>
                            </div> 
                            -->

                            <div class="inputBox" id="inputBox" style="display: none;">
                                <input type="text" id="campo-input" name="url" class="url_atividade" accept="application/pdf" value="<?= e($url) ?>" />
                                <!-- i tag display none when is file input -->
                                <i id="i-tag"> </i>
                                <!-- label-file class display none when is url input -->
                                <label for="campo-input" id="label-file" style="display: none;">
                                    Escolha um pdf
                                </label>
                            </div>

                            <p id="msg-url"></p>

                            <?php
                            $idAula = "";
                            if (isset($aulaInfo['idAula'])) {
                                $idAula = $aulaInfo['idAula'];
                            }
                            ?>
                            <input type="hidden" name="idAula" value="<?= e($idAula) ?>" />

                            <input class="submit-btn" type="submit" name="CadastrarAtividade" value="Cadastro Atividade" />
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="aulas-wrapper">
            <div class="aula">
              <p class="titulo-curso">
                01 Titulo Aulaadssadsadsa d dasdasd asd
              </p>
              <p class="subtitulo-curso">Desc Aula</p>
              <p class="num-atv">Numero de Atividades:</p>
            </div>
          </div> -->
    </div>

</div>