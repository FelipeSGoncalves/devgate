<?php

namespace Core;

/**
 * Configurações básicas do site.
 *
 */
abstract class Config
{
    /**
     * Possui as constantes com as configurações.
     * Configurações de endereço do projeto.
     * Página principal do projeto.
     * Credenciais de acesso ao banco de dados
     * E-mail do administrador.
     * 
     * @return void
     */
    protected function config(): void
    {
        // URL base do sistema. No Docker vem do .env (APP_URL); sem ela, vale o endereço usado no XAMPP
        $url = rtrim($this->env('APP_URL', 'http://localhost/DevGateOficial'), '/') . '/';

        // URL padrão do sistema
        define('URL', $url);

        // URL para a área administrativa do sistema
        define('URLADM', $url . 'admin-');

        //URL para a utilização de assets
        define('URLSRC', $url . 'App/');

        //URL para as imagems de curso 
        define('URL_curso', $url . 'App/assets/data/cursos/');

        //URL para as imagems de atividade
        define('URL_atividade', $url . 'App/assets/data/atividades/');

        define('CONTROLLER', 'Login');
        define('METODO', 'index');
        define('CONTROLLERERRO', 'Login');

        //Credenciais do banco de dados
        define('DB', 'mysql');
        define('HOST', $this->env('DB_HOST', 'localhost'));
        define('USER', $this->env('DB_USER', 'root'));
        define('PASS', $this->env('DB_PASS', 'root'));
        define('DBNAME', $this->env('DB_NAME', 'devgate_database'));
        define('PORT', (int) $this->env('DB_PORT', '3306'));

        //Credencias de contato
        define('EMAILADM', $this->env('EMAIL_ADM', 'DevGateOficial@gmail.com'));
    }

    /**
     * Lê uma variável de ambiente, usando o valor padrão quando ela não existe ou está vazia.
     *
     * @param string $name Nome da variável
     * @param string $default Valor padrão
     * @return string
     */
    private function env(string $name, string $default): string
    {
        $value = getenv($name);

        return ($value === false || $value === '') ? $default : $value;
    }
}
