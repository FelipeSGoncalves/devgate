<?php

namespace Admin\Controllers;

use Admin\Models\helper\AdminCursoPermission;
use Core\Csrf;

/**
 * Controller responsável por deletar a aula.
 * Aceita apenas POST com token CSRF válido, enviado pelo dono do curso ou por um administrador.
 */
class AdminDeleteAula
{
    /**
     * Deleta a aula e as atividades ligadas a ela.
     *
     * @return void
     */
    public function index(string|int|null $idAula = null): void
    {
        $dataForm = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        if (!Csrf::check($dataForm)) {
            AdminCursoPermission::deny("Erro: Requisição inválida. Recarregue a página e tente novamente.");
            return;
        }

        $idAula = (int) ($dataForm['idAula'] ?? $idAula);
        $idCurso = AdminCursoPermission::cursoIdFromAula($idAula);

        if ($idCurso === null or !AdminCursoPermission::canManageCurso($idCurso)) {
            AdminCursoPermission::deny();
            return;
        }

        $delete = new \Admin\Models\AdminDeleteAula();
        $delete->getAtividades($idAula);

        if (!$delete->getResult()) {
            $_SESSION['msg'] = "<p style='color: red'>Erro: Aula não deletada!</p>";
        }

        $urlRedirect = URLADM . "view-curso/index/{$idCurso}";
        header("Location: $urlRedirect");
    }
}
