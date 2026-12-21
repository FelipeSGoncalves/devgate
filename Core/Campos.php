<?php

namespace Core;

/**
 * Cuida dos nomes de campos que vêm de formulários.
 *
 * As classes de CRUD usam as chaves do array como nomes de coluna na QUERY, e nome de coluna
 * não pode ser passado por link (:campo). Por isso os nomes precisam ser conferidos antes.
 */
class Campos
{
    /**
     * Mantém apenas os campos permitidos. Campo permitido que não foi enviado vira texto vazio.
     *
     * @param array|null $data Dados recebidos do formulário
     * @param array $allowed Nomes dos campos que o formulário pode enviar
     * @return array
     */
    public static function only(array|null $data, array $allowed): array
    {
        $result = [];
        foreach ($allowed as $field) {
            $result[$field] = $data[$field] ?? '';
        }

        return $result;
    }

    /**
     * Confere se todas as chaves são nomes de coluna simples (letras, números e _).
     *
     * @param array $data
     * @return boolean
     */
    public static function valid(array $data): bool
    {
        foreach (array_keys($data) as $field) {
            if (!preg_match('/\A[A-Za-z_][A-Za-z0-9_]*\z/', (string) $field)) {
                return false;
            }
        }

        return $data !== [];
    }
}
