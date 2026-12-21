# Instalar a Devgate no Ubuntu com Docker

A Devgate roda separada dos outros projetos do servidor: tem containers, rede e banco próprios.
A única coisa que não pode repetir é a porta. O padrão aqui é a 8081.

## 1. Conferir o servidor

```bash
docker compose version
sudo ss -ltnp | grep ':8081 '
hostname -I
```

- O primeiro comando precisa mostrar uma versão.
- O segundo não pode mostrar nada. Se mostrar, a 8081 está ocupada: escolha outra porta e use-a no lugar de 8081 nos próximos passos.
- O primeiro IP do terceiro comando é o do servidor. Os exemplos usam `192.168.0.10`.

## 2. Baixar o projeto

```bash
cd ~
git clone https://github.com/FelipeSGoncalves/devgate.git
cd devgate
```

## 3. Configurar

Cria o `.env` e gera as senhas do banco:

```bash
cp .env.example .env
sed -i "s/^DB_PASS=.*/DB_PASS=$(openssl rand -hex 24)/; s/^DB_ROOT_PASS=.*/DB_ROOT_PASS=$(openssl rand -hex 24)/" .env
nano .env
```

No editor, ajuste estas linhas com o IP do servidor:

```
APP_URL=http://192.168.0.10:8081
APP_BIND=192.168.0.10
APP_PORT=8081
```

`APP_URL` tem que ser igual ao endereço digitado no navegador. Se estiver errado, o site abre sem estilo e os links quebram.

Para o cadastro e a recuperação de senha funcionarem, preencha também as linhas `SMTP_`. Dá para fazer depois.

## 4. Subir

```bash
docker compose up -d --build
docker compose ps
```

A primeira vez leva alguns minutos. No fim, `app` e `db` devem aparecer como `Up`. Os cursos e usuários de exemplo entram sozinhos.

## 5. Criar o admin e o estudante de teste

O banco vem com usuários de exemplo cujas senhas são públicas. Este comando apaga todos eles e cria só dois,
`admin` e `estudante`. As senhas aparecem uma única vez, então anote:

```bash
docker compose exec app php docker/usuarios-iniciais.php
```

Os cursos de exemplo continuam e passam para o `admin`. Contas criadas por outras pessoas não são alteradas.

Para gerar outra senha depois: `docker compose exec app php docker/definir-senha.php admin`.

## 6. Entrar

Abra o endereço do `APP_URL` e entre com `admin` ou `estudante` e a senha do passo 5.

## Antes de abrir para a internet

Coloque HTTPS na frente (Nginx, Caddy ou o proxy que o servidor já usa), senão as senhas trafegam abertas.
Nesse caso use `APP_BIND=127.0.0.1` e `APP_URL=https://seu-dominio`, com o proxy apontando para `127.0.0.1:8081`.
Se o proxy também rodar em container, ele não alcança `127.0.0.1` do servidor e precisa entrar na rede `devgate_default`.

As portas publicadas pelo Docker passam por cima do `ufw`.

## Dia a dia

Rode na pasta do projeto:

```bash
docker compose logs -f app                      # ver erros
git pull && docker compose up -d --build        # atualizar
docker compose up -d                            # aplicar mudança no .env
docker compose down                             # parar (os dados ficam)
```

`docker compose down -v` apaga o banco e os arquivos enviados.

Backup:

```bash
docker compose exec -T db sh -c 'mysqldump --no-tablespaces -udevgate -p"$MYSQL_PASSWORD" devgate_database' > backup.sql
docker compose cp app:/var/www/html/App/assets/data ./backup-uploads
```
