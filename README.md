<p align="center">
  <img src="App/assets/img/logo-devgate-bg-preto.png" alt="Logo da DevGate" width="110">
</p>

<h1 align="center">DevGate</h1>

<p align="center">Plataforma de cursos de informática para quem está começando a programar.</p>

<p align="center">
  <a href="#sobre">Sobre</a> ·
  <a href="#funcionalidades">Funcionalidades</a> ·
  <a href="#como-rodar">Como rodar</a> ·
  <a href="#estrutura">Estrutura</a> ·
  <a href="#autores">Autores</a>
</p>

![Lista de cursos disponíveis para o estudante](docs/img/cursos.jpg)

## Sobre

A DevGate foi desenvolvida no curso Técnico em Informática do Instituto Federal do Paraná (IFPR). Professores criam cursos com aulas, vídeos e materiais em PDF, e estudantes se inscrevem e acompanham as aulas.

O projeto é de 2023 e está sendo revisado: agora roda em Docker e recebeu correções de segurança.

## Funcionalidades

**Estudante**
- Cadastro com confirmação por e-mail e recuperação de senha
- Busca e inscrição em cursos
- Aulas com vídeos e PDFs, com marcação das já assistidas
- Pedido para se tornar professor

**Professor**
- Criação e edição dos próprios cursos, aulas e atividades
- Editor de texto com formatação

**Administrador**
- Gerenciamento de todos os cursos e usuários
- Aprovação dos pedidos para virar professor
- Configuração dos e-mails enviados pelo site

| Aula, na visão do estudante | Curso, na área administrativa |
| :---: | :---: |
| ![Aula com a lista de vídeos](docs/img/aula.jpg) | ![Edição de um curso e suas aulas](docs/img/admin-curso.jpg) |

## Como rodar

### Com Docker (recomendado)

Precisa do Docker com o Compose. Em um terminal Linux:

```bash
git clone https://github.com/FelipeSGoncalves/devgate.git
cd devgate
cp .env.example .env
sed -i "s/^DB_PASS=.*/DB_PASS=$(openssl rand -hex 24)/; s/^DB_ROOT_PASS=.*/DB_ROOT_PASS=$(openssl rand -hex 24)/" .env
docker compose up -d --build
```

Quando `docker compose ps` mostrar o `db` como `healthy`, crie os usuários `admin` e `estudante`. As senhas aparecem uma única vez:

```bash
docker compose exec app php docker/usuarios-iniciais.php
```

Abra <http://localhost:8081> e entre com um deles.

Para instalar em um servidor, configurar o envio de e-mail e fazer backup, siga o [DEPLOY.md](DEPLOY.md).

### Com XAMPP ou WAMP

1. Copie o projeto para a pasta pública do servidor (`htdocs` no XAMPP, `www` no WAMP) com o nome `DevGateOficial`.
2. Crie o banco `devgate_database` e importe os arquivos de `DATABASE/DevGate_backup`.
3. Confira o usuário e a senha do banco em `Core/Config.php`. O padrão é `root` / `root`.
4. Abra <http://localhost/DevGateOficial>.

O Apache precisa do `mod_rewrite` ativo. O banco importado traz usuários de exemplo, então use essa opção só para desenvolvimento.

## Tecnologias

- **Back-end:** PHP 8 em MVC próprio, com PDO e PHPMailer
- **Banco de dados:** MySQL 8
- **Front-end:** HTML, Sass e JavaScript, com o editor Trumbowyg
- **Ambiente:** Docker e Apache

## Estrutura

```
App/
├── Admin/      área de professores e administradores (Controllers, Models, Views)
├── Public/     login, cadastro e área do estudante (Controllers, Models, Views)
└── assets/     CSS, JavaScript, imagens e arquivos enviados
Core/           rotas, configuração, proteção CSRF e filtros de saída
DATABASE/       estrutura e dados de exemplo do banco
docker/         configuração do Apache e do PHP, e scripts de usuários
index.php       ponto de entrada de todas as páginas
```

## Autores

- [Daniel Chielle](https://github.com/LeinadRPFI), back-end
- [Felipe Gonçalves](https://github.com/FelipeSGoncalves), back-end
- [Gabriel Brambilla](https://github.com/GabrielEduardoBrambilla), front-end
