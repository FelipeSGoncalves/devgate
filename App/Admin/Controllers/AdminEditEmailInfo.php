<?php

namespace Admin\Controllers;

use Core\Csrf;

/**
 * Controller da página de configuração dos e-mails enviados pelo site.
 */
class AdminEditEmailInfo
{
    /** @var array|string|null $data Recebe os dados que devem ser enviados para a VIEW.*/
    private array|string|null $data = [];

    /** @var array|null $dataForm Recebe os dados do formulário.*/
    private array|null $dataForm;

    /**
     * Instancia a classe responsável em carregar a View.
     * E envia os dados para a View.
     * 
     * @return void
     */
    public function index(): void
    {
        $this->dataForm = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        if (!empty($this->dataForm['EditEmail'])) {
            $this->editEmailInfo();
            return;
        }

        $this->loadView();
    }

    /**
     * Recebe os dados da VIEW, através de um formulário.
     * Instancia a MODEL responsável na edição do e-mail.
     * 
     * @return void
     */
    private function editEmailInfo(): void
    {
        if (!Csrf::check($this->dataForm)) {
            $_SESSION['msg'] = "<p style='color: red'>Erro: Requisição inválida. Recarregue a página e tente novamente.</p>";
            $this->loadView();
            return;
        }

        $editEmail = new \Admin\Models\AdminEditEmailInfo();
        $editEmail->updateEmail($this->dataForm);

        if ($editEmail->getResult()) {
            $urlRedirect = URLADM . "edit-email-info/index";
            header("Location: $urlRedirect");
        } else {
            // Mantém na tela o que foi digitado
            $this->data['form'] = $this->dataForm;
            $this->loadView();
        }
    }

    /**
     * Método responsável em carregar a VIEW referente ao CONTROLLER.
     * Passa os dados a serem carregados na VIEW.
     * 
     * @return void
     */
    private function loadView(): void
    {
        $viewEmailInfo = new \Admin\Models\AdminEditEmailInfo();
        $viewEmailInfo->viewEmailInfo();

        $this->data['listEmails'] = $viewEmailInfo->getResultBd() ?? [];
        $this->data['smtpEnv'] = \Admin\Models\AdminEditEmailInfo::smtpEnv();

        $loadView = new \Core\ConfigViewAdm("Views/email/editEmailInfo", $this->data);
        $loadView->loadView();
    }
}
