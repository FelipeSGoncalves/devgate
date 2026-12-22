<?php

namespace Admin\Models;

/**
 * Classe responsável em deletar usuários no banco de dados
 */
class AdminDeleteUsuario
{
    /** @var bool $result Recebe o resultado da operação de delete*/
    private bool $result = false;

    /** @var int $idUsuario Recebe o id do usuário que deve ser deletado no banco de dados*/
    private int $idUsuario;

    /**
     * Retorna true quando o usuário foi deletado, e false quando ocorreu algum problema.
     *
     * @return boolean
     */
    public function getResult(): bool
    {
        return $this->result;
    }

    /**
     * Deleta o usuário, suas matrículas e seu endereço.
     * Administradores e responsáveis por cursos não são deletados. As verificações vêm antes
     * de qualquer alteração, para não deixar o usuário deletado pela metade.
     *
     * @param int $idUsuario ID do usuário que deve ser deletado
     * @return void
     */
    public function deleteUsuario(int $idUsuario): void
    {
        $this->idUsuario = $idUsuario;

        $read = new \Admin\Models\helper\crud\AdminRead();
        $read->fullRead("SELECT tipoUsuario, endereco FROM usuario WHERE idUsuario =:idUsuario", "idUsuario={$this->idUsuario}");
        $usuario = $read->getResult()[0] ?? null;

        if ($usuario === null) {
            $this->error("Usuário não encontrado!");
            return;
        }

        if ($usuario['tipoUsuario'] == 'administrador') {
            $this->error("Um administrador não pode ser deletado!");
            return;
        }

        $cursos = new \Admin\Models\helper\crud\AdminRead();
        $cursos->fullRead("SELECT idCurso FROM curso WHERE idResponsavel =:idUsuario", "idUsuario={$this->idUsuario}");

        if (!empty($cursos->getResult())) {
            $this->error("Este usuário é responsável por cursos. Exclua os cursos dele antes de deletá-lo.");
            return;
        }

        $delete = new \Admin\Models\helper\crud\AdminDelete();
        $delete->fullDelete("DELETE FROM usuario_has_curso WHERE usuario_idUsuario = {$this->idUsuario}");
        $delete->executeDelete("usuario", (string) $this->idUsuario);

        if (!$delete->getResult()) {
            $this->error("Usuário não deletado!");
            return;
        }

        // O usuário aponta para o endereço, por isso o endereço é deletado por último
        if ($usuario['endereco'] !== null) {
            $delete->executeDelete("endereco", (string) $usuario['endereco']);
        }

        $_SESSION['msg_redirect'] = "<p style='color: green'>Usuário deletado com sucesso!</p>";
        $this->result = true;
    }

    /**
     * @param string $msg
     * @return void
     */
    private function error(string $msg): void
    {
        $_SESSION['msg_redirect'] = "<p style='color: red'>Erro: {$msg}</p>";
        $this->result = false;
    }
}
