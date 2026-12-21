# Rodar a Devgate no Ubuntu com Docker

Precisa de Docker com o plugin Compose (`docker compose version` tem que responder).

> **Não abra para a internet ainda.** Há correções de segurança pendentes. Por enquanto, use só na rede local.

## Subir pela primeira vez

```bash
git clone https://github.com/FelipeSGoncalves/devgate.git
cd devgate
```

Na pasta do projeto:

```bash
cp .env.example .env
sed -i "s/^DB_PASS=.*/DB_PASS=$(openssl rand -hex 24)/; s/^DB_ROOT_PASS=.*/DB_ROOT_PASS=$(openssl rand -hex 24)/" .env
nano .env
```

No `.env`, ajuste:

- `APP_BIND`: o IP do servidor na rede local (veja com `hostname -I`).
- `APP_PORT`: uma porta livre. Confira as ocupadas com `sudo ss -ltnp`; o mooc-ifpr pode já usar a 8080.
- `APP_URL`: o endereço usado no navegador, por exemplo `http://192.168.0.10:8080`. Se estiver errado, o site abre sem estilo e os links quebram.

Depois:

```bash
docker compose up -d --build
docker compose ps
```

O banco é importado sozinho, com os cursos e usuários de exemplo.

## Trocar as senhas de exemplo

As senhas do README são públicas. Este comando gera uma nova para cada usuário e mostra na tela uma única vez:

```bash
docker compose exec app php docker/definir-senha.php --todos
```

O administrador é `MarcelaDosGatos`. Para trocar só uma: `docker/definir-senha.php MarcelaDosGatos`.

## E-mail

Confirmação de cadastro e recuperação de senha usam o SMTP gravado no banco, que hoje é uma caixa de testes
do Mailtrap: os e-mails não chegam a ninguém. Configure um SMTP real no painel, em `admin-edit-email-info/index`.

## Dia a dia

```bash
docker compose logs -f app       # ver erros
git pull                         # baixar código novo
docker compose up -d --build     # aplicar código novo ou mudança no .env
docker compose down              # parar (os dados ficam)
```

`docker compose down -v` apaga o banco e os arquivos enviados.

Backup:

```bash
docker compose exec -T db sh -c 'mysqldump --no-tablespaces -udevgate -p"$MYSQL_PASSWORD" devgate_database' > backup.sql
docker compose cp app:/var/www/html/App/assets/data ./backup-uploads
```
