<?php

namespace Admin\Controllers;

use Core\Csrf;

/**
 * Controller responsável em aceitar ou recusar o pedido de um aluno para virar professor.
 * Aceita apenas POST com token CSRF válido. O acesso só de administradores é verificado em Core\CarregarPg.
 */
class AdminUpgradeUsuario
{
    /**
     * Aceita a solicitação: o aluno vira professor.
     *
     * @return void
     */
    public function index(): void
    {
        $this->responder(
            ['tipoUsuario' => 'professor', 'adms_user_sits' => 1],
            "Solicitação aceita. O usuário agora é professor."
        );
    }

    /**
     * Recusa a solicitação: o usuário continua aluno e volta à situação ativa.
     *
     * @return void
     */
    public function recusar(): void
    {
        $this->responder(['adms_user_sits' => 1], "Solicitação recusada.");
    }

    /**
     * Grava a resposta no usuário, apenas se ele tiver uma solicitação pendente (situação 4).
     *
     * @param array $dados Campos do usuário que devem ser alterados
     * @param string $msg Mensagem de sucesso
     * @return void
     */
    private function responder(array $dados, string $msg): void
    {
        $dataForm = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        if (!Csrf::check($dataForm)) {
            $this->redirect("red", "Erro: Requisição inválida. Recarregue a página e tente novamente.");
            return;
        }

        $id = (int) ($dataForm['idUsuario'] ?? 0);

        $read = new \Admin\Models\helper\crud\AdminRead();
        $read->fullRead("SELECT idUsuario FROM usuario WHERE idUsuario =:idUsuario AND adms_user_sits =:sit", "idUsuario={$id}&sit=4");

        if (empty($read->getResult())) {
            $this->redirect("red", "Erro: Este usuário não tem solicitação pendente.");
            return;
        }

        $update = new \Admin\Models\helper\crud\AdminUpdate();
        $update->executeUpdate("usuario", $dados, "WHERE idUsuario=:id", "id={$id}");

        if ($update->getResult()) {
            $this->redirect("green", $msg);
        } else {
            $this->redirect("red", "Erro: Não foi possível responder à solicitação.");
        }
    }

    /**
     * @param string $cor
     * @param string $msg
     * @return void
     */
    private function redirect(string $cor, string $msg): void
    {
        $_SESSION['msg_redirect'] = "<p style='color: {$cor}'>{$msg}</p>";
        $urlRedirect = URLADM . "list-solicitacoes/index";
        header("Location: $urlRedirect");
    }
}
