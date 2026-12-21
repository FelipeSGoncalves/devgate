<?php

namespace Core;

/**
 * Proteção contra CSRF (Cross-Site Request Forgery).
 *
 * Gera um token aleatório por sessão, que deve ser enviado em todo formulário
 * que altera dados. Ao receber o POST, o token enviado é comparado com o da sessão.
 */
class Csrf
{
    /** Nome do campo do formulário que carrega o token */
    public const FIELD = 'csrf_token';

    /**
     * Retorna o token da sessão, criando um novo caso ainda não exista.
     *
     * @return string
     */
    public static function token(): string
    {
        if (empty($_SESSION[self::FIELD])) {
            $_SESSION[self::FIELD] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::FIELD];
    }

    /**
     * Retorna o campo oculto (input hidden) com o token, pronto para ser colocado dentro de um <form>.
     *
     * @return string
     */
    public static function field(): string
    {
        return '<input type="hidden" name="' . self::FIELD . '" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Verifica se a requisição é um POST com um token válido.
     * Remove o token do array do formulário, para que ele não seja enviado ao banco de dados junto com os outros campos.
     *
     * @param array|null $dataForm Dados recebidos do formulário (alterado por referência)
     * @return boolean
     */
    public static function check(array|null &$dataForm): bool
    {
        $sent = $dataForm[self::FIELD] ?? null;

        if (is_array($dataForm)) {
            unset($dataForm[self::FIELD]);
        }

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return false;
        }

        if (!is_string($sent) or empty($_SESSION[self::FIELD])) {
            return false;
        }

        return hash_equals($_SESSION[self::FIELD], $sent);
    }
}
