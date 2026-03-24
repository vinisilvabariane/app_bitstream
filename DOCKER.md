# Docker

## Subir a aplicacao

```bash
cp .env.example .env
docker compose up --build
```

## Acessos

- Aplicacao: `http://localhost:8080/app_prisma/`
- MySQL: `localhost:3306`

## Variaveis de ambiente

- Defina `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` e `MYSQL_ROOT_PASSWORD` no arquivo `.env`.
- Nao versione o `.env` com credenciais reais.

## Observacoes

- O schema inicial e criado automaticamente pelo arquivo `docker/mysql/init.sql`.
- Nenhum usuario padrao e criado automaticamente no banco.
- Os uploads ficam persistidos no diretorio local `public/` porque o projeto e montado no container via bind mount.
