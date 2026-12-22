<?php

namespace Admin\Models;

/**
 * Lê e edita os e-mails enviados pelo site (tabela adms_email).
 *
 * Quando SMTP_HOST está definido no .env, o servidor e o remetente vêm de lá
 * (veja PublicSendEmail) e só o título e o nome do remetente são editáveis.
 */
class AdminEditEmailInfo
{
    /** Campos que o .env substitui quando SMTP_HOST está definido */
    private const CAMPOS_SMTP = ['email', 'host', 'port', 'smtpsecure', 'username', 'password'];

    /** @var bool $result Retorna true quando o processo foi executado com sucesso*/
    private bool $result = false;

    /** @var array|null $resultBd Recebe os registro do banco de dados*/
    private array|null $resultBd = null;

    /**
     * Retorna true qwuando executar o processo com sucesso, retorna false quando ocorrer algum erro
     * @return boolean
     */
    public function getResult(): bool
    {
        return $this->result;
    }

    /**
     * Retorna os registro do banco de dados
     * @return array|null
     */
    public function getResultBd(): array|null
    {
        return $this->resultBd;
    }

    /**
     * Informa se o servidor de e-mail vem do .env
     * @return boolean
     */
    public static function smtpEnv(): bool
    {
        return SMTPHOST !== '';
    }

    /**
     * Lista os e-mails configurados. A senha não é devolvida, só se ela existe (tem_senha).
     *
     * @return void
     */
    public function viewEmailInfo(): void
    {
        $viewEmail = new \Admin\Models\helper\crud\AdminRead();
        $viewEmail->fullRead("SELECT idEmail, title, name, email, host, username, smtpsecure, port,
                                COALESCE(password, '') != '' AS tem_senha
                            FROM adms_email ORDER BY idEmail");

        $this->resultBd = $viewEmail->getResult();

        if ($this->resultBd) {
            $this->result = true;
        } else {
            $_SESSION['msg'] = "<p style='color: red;'> Dados do email não encontrados!</p>";
            $this->result = false;
        }
    }

    /**
     * Valida e grava os dados de um e-mail.
     * Senha em branco mantém a que já está salva.
     *
     * @param array|null $data Dados do formulário
     * @return void
     */
    public function updateEmail(array|null $data = null): void
    {
        $this->result = false;
        $idEmail = (int) ($data['idEmail'] ?? 0);

        $read = new \Admin\Models\helper\crud\AdminRead();
        $read->fullRead("SELECT password FROM adms_email WHERE idEmail =:id", "id={$idEmail}");
        $atual = $read->getResult()[0] ?? null;

        if ($atual === null) {
            $this->error("E-mail não encontrado!");
            return;
        }

        $campos = array_merge(['title', 'name'], self::smtpEnv() ? [] : self::CAMPOS_SMTP);
        $dados = \Core\Campos::only($data, $campos);

        foreach ($dados as $campo => $valor) {
            if (!is_string($valor)) {
                $this->error("Dados inválidos!");
                return;
            }
            // Na senha, espaço pode fazer parte do valor
            $dados[$campo] = $campo === 'password' ? $valor : trim($valor);
        }

        if (!self::smtpEnv() and $dados['password'] === '') {
            if (empty($atual['password'])) {
                $this->error("Informe a senha do servidor de e-mail!");
                return;
            }
            unset($dados['password']);
        }

        $erro = $this->validar($dados);

        if ($erro !== null) {
            $this->error($erro);
            return;
        }

        $updateEmail = new \Admin\Models\helper\crud\AdminUpdate();
        $updateEmail->executeUpdate("adms_email", $dados, "WHERE idEmail=:id", "id={$idEmail}");

        if ($updateEmail->getResult()) {
            $_SESSION['msg_redirect'] = "<p style='color: green;'> Informações atualizadas com sucesso! </p>";
            $this->result = true;
        } else {
            $this->error("Não foi possível atualizar as informações!");
        }
    }

    /**
     * Confere os campos enviados.
     *
     * @param array $dados
     * @return string|null Mensagem de erro, ou null quando está tudo certo
     */
    private function validar(array $dados): string|null
    {
        if (in_array('', $dados, true)) {
            return "Necessário preencher todos os campos!";
        }

        foreach ($dados as $campo => $valor) {
            // Tamanho das colunas em adms_email
            if (mb_strlen($valor) > ($campo === 'password' ? 45 : 220)) {
                return $campo === 'password' ? "A senha pode ter no máximo 45 caracteres!" : "Cada campo pode ter no máximo 220 caracteres!";
            }
        }

        if (self::smtpEnv()) {
            return null;
        }

        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            return "E-mail do remetente inválido!";
        }

        if (filter_var($dados['port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]) === false) {
            return "A porta deve ser um número entre 1 e 65535!";
        }

        // Valores que o PHPMailer entende (ENCRYPTION_STARTTLS e ENCRYPTION_SMTPS)
        if (!in_array($dados['smtpsecure'], ['tls', 'ssl'], true)) {
            return "Tipo de segurança inválido!";
        }

        return null;
    }

    /**
     * @param string $msg
     * @return void
     */
    private function error(string $msg): void
    {
        $_SESSION['msg'] = "<p style='color: red;'> Erro: {$msg}</p>";
        $this->result = false;
    }
}
