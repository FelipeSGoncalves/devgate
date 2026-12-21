<?php

namespace Admin\Models\helper;

/**
 * Verifica se o usuário logado pode alterar um curso (e suas aulas e atividades).
 *
 * Regra: o administrador pode alterar qualquer curso; o professor só pode alterar
 * os cursos em que ele é o responsável (curso.idResponsavel).
 */
class AdminCursoPermission
{
    /**
     * Verifica se o usuário logado pode alterar o curso informado.
     *
     * @param int|string|null $idCurso
     * @return boolean
     */
    public static function canManageCurso(int|string|null $idCurso): bool
    {
        $idCurso = (int) $idCurso;

        if ($idCurso <= 0 or empty($_SESSION['user_idUsuario'])) {
            return false;
        }

        $read = new \Admin\Models\helper\crud\AdminRead();
        $read->fullRead("SELECT idResponsavel FROM curso WHERE idCurso =:id LIMIT :limit", "id={$idCurso}&limit=1");
        $curso = $read->getResult();

        if (empty($curso)) {
            return false;
        }

        if (($_SESSION['user_tipoUsuario'] ?? '') == 'administrador') {
            return true;
        }

        return (int) $curso[0]['idResponsavel'] === (int) $_SESSION['user_idUsuario'];
    }

    /**
     * Verifica se o usuário logado pode alterar a aula informada (através do curso da aula).
     *
     * @param int|string|null $idAula
     * @return boolean
     */
    public static function canManageAula(int|string|null $idAula): bool
    {
        $idCurso = self::cursoIdFromAula($idAula);

        return $idCurso !== null and self::canManageCurso($idCurso);
    }

    /**
     * Verifica se o usuário logado pode alterar a atividade informada (através do curso da aula da atividade).
     *
     * @param int|string|null $idAtividade
     * @return boolean
     */
    public static function canManageAtividade(int|string|null $idAtividade): bool
    {
        $idAula = self::aulaIdFromAtividade($idAtividade);

        return $idAula !== null and self::canManageAula($idAula);
    }

    /**
     * Retorna o id do curso ao qual a aula pertence, ou null se a aula não existir.
     *
     * @param int|string|null $idAula
     * @return integer|null
     */
    public static function cursoIdFromAula(int|string|null $idAula): int|null
    {
        $idAula = (int) $idAula;

        $read = new \Admin\Models\helper\crud\AdminRead();
        $read->fullRead("SELECT idCurso FROM aula WHERE idAula =:id LIMIT :limit", "id={$idAula}&limit=1");
        $aula = $read->getResult();

        return empty($aula) ? null : (int) $aula[0]['idCurso'];
    }

    /**
     * Retorna o id da aula à qual a atividade pertence, ou null se a atividade não existir.
     *
     * @param int|string|null $idAtividade
     * @return integer|null
     */
    public static function aulaIdFromAtividade(int|string|null $idAtividade): int|null
    {
        $idAtividade = (int) $idAtividade;

        $read = new \Admin\Models\helper\crud\AdminRead();
        $read->fullRead("SELECT idAula FROM atividade WHERE idAtividade =:id LIMIT :limit", "id={$idAtividade}&limit=1");
        $atividade = $read->getResult();

        return empty($atividade) ? null : (int) $atividade[0]['idAula'];
    }

    /**
     * Grava a mensagem de erro de permissão e redireciona para a lista de cursos.
     *
     * @param string $msg
     * @return void
     */
    public static function deny(string $msg = "Erro: Você não tem permissão para alterar este curso!"): void
    {
        $_SESSION['msg'] = "<p style='color: red'>{$msg}</p>";
        $urlRedirect = URLADM . "list-cursos/index";
        header("Location: $urlRedirect");
    }
}
