<?php

namespace Admin\Controllers;

use Admin\Models\helper\AdminCursoPermission;
use Core\Csrf;

/**
 * Controller responsável por deletar a atividade.
 * Aceita apenas POST com token CSRF válido, enviado pelo dono do curso ou por um administrador.
 */
class AdminDeleteAtividade
{
    /**
     * Deleta a atividade.
     *
     * @return void
     */
    public function index(string|int|null $idAtividade = null): void
    {
        $dataForm = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        if (!Csrf::check($dataForm)) {
            AdminCursoPermission::deny("Erro: Requisição inválida. Recarregue a página e tente novamente.");
            return;
        }

        $idAtividade = (int) ($dataForm['idAtividade'] ?? $idAtividade);
        $idAula = AdminCursoPermission::aulaIdFromAtividade($idAtividade);

        if ($idAula === null or !AdminCursoPermission::canManageAula($idAula)) {
            AdminCursoPermission::deny();
            return;
        }

        $delete = new \Admin\Models\helper\crud\AdminDelete();
        $delete->executeDelete("atividade", (string) $idAtividade);

        if (!$delete->getResult()) {
            $_SESSION['msg'] = "<p style='color: red'>Erro: Atividade não deletada!</p>";
        }

        $urlRedirect = URLADM . "view-aula/index/{$idAula}";
        header("Location: $urlRedirect");
    }
}
