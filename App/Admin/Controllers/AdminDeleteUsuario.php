<?php

namespace Admin\Controllers;

use Core\Csrf;

/**
 * Controller responsavel em instanciar o método DELETE, para excluir o usuario em questão.
 * Aceita apenas POST com token CSRF válido. O acesso só de administradores é verificado em Core\CarregarPg.
 */
class AdminDeleteUsuario
{
    /**
     * @return void
     */
    public function index(): void
    {
        $dataForm = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        if (!Csrf::check($dataForm)) {
            $_SESSION['msg_redirect'] = "<p style='color: red'>Erro: Requisição inválida. Recarregue a página e tente novamente.</p>";
        } else {
            $deleteUser = new \Admin\Models\AdminDeleteUsuario();
            $deleteUser->deleteUsuario((int) ($dataForm['idUsuario'] ?? 0));
        }

        $urlRedirect = URLADM . "list-usuarios/index";
        header("Location: $urlRedirect");
    }
}
