# Docker

## Subir a aplicacao

```bash
cp .env.example .env
docker compose up --build
```

## Acessos

- Aplicacao: `http://localhost:8080/app_bitstream/`
- MySQL: `localhost:3306`
- MQTT TCP: `localhost:1883`
- MQTT WebSocket: `ws://localhost:9001`

## Variaveis de ambiente

- Defina `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `MYSQL_ROOT_PASSWORD`, `APP_BASE_PATH` e as variaveis `MQTT_*` no arquivo `.env`.
- Nao versione o `.env` com credenciais reais.

## Observacoes

- O schema inicial e criado automaticamente pelo arquivo `docker/mysql/init.sql`.
- O broker MQTT sobe junto no servico `mqtt` usando Eclipse Mosquitto.
- Um usuario padrao e criado automaticamente no banco para o primeiro acesso.
- Os uploads ficam persistidos no diretorio local `public/` porque o projeto e montado no container via bind mount.

## Login inicial

- Usuario: `admin`
- Senha: `bitstream123`
