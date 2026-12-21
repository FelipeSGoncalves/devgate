<?php

namespace Admin\Controllers;

use Admin\Models\helper\AdminCursoPermission;
use Core\Csrf;

/**
 * Controller responsável por deletar o curso.
 * Aceita apenas POST com token CSRF válido, enviado pelo dono do curso ou por um administrador.
 */
class AdminDeleteCurso
{
    /**
     * Deleta o curso e todas as aulas, atividades e matrículas ligadas a ele.
     *
     * @return void
     */
    public function index(string|int|null $idCurso = null): void
    {
        $dataForm = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        if (!Csrf::check($dataForm)) {
            AdminCursoPermission::deny("Erro: Requisição inválida. Recarregue a página e tente novamente.");
            return;
        }

        $idCurso = (int) ($dataForm['idCurso'] ?? $idCurso);

        if (!AdminCursoPermission::canManageCurso($idCurso)) {
            AdminCursoPermission::deny();
            return;
        }

        $delete = new \Admin\Models\AdminDeleteCurso();
        $delete->getAulas($idCurso);

        if ($delete->getResult()) {
            $urlRedirect = URLADM . "list-cursos/index/";
            header("Location: $urlRedirect");
        } else {
            $_SESSION['msg'] = "<p style='color: red'>Erro: Curso não deletado!</p>";
            $urlRedirect = URLADM . "view-curso/index/{$idCurso}";
            header("Location: $urlRedirect");
        }
    }
}
