# Bitstream

Aplicacao web em PHP para login, catalogo e gerenciamento de videos, com persistencia em MySQL e integracao com MQTT para comunicacao em tempo real.

## Visao geral

O projeto usa uma estrutura simples em PHP com separacao por `controllers`, `models`, `views` e arquivos de configuracao. O frontend usa JavaScript e Bootstrap, enquanto o ambiente de desenvolvimento pode ser executado localmente ou via Docker.

## Stack

- PHP 8.2+
- Apache
- MySQL 8
- JavaScript
- Bootstrap 5
- MQTT com Eclipse Mosquitto
- Docker Compose para ambiente local completo

## Estrutura do projeto

```text
.
|-- configs/        # conexao com banco, roteamento e tratamento de erros
|-- controllers/    # regras das acoes HTTP
|-- models/         # acesso e manipulacao de dados
|-- views/          # telas da aplicacao
|-- public/         # CSS, JS, imagens e arquivos publicos
|-- includes/       # componentes compartilhados, como footer e navbar
|-- docker/         # configuracoes de Apache, MySQL e Mosquitto
|-- index.php       # ponto de entrada da aplicacao
|-- docker-compose.yml
```

## Requisitos

### Com Docker

- Docker
- Docker Compose

### Sem Docker

- PHP 8.2+ com extensao `pdo_mysql`
- Apache ou outro servidor HTTP com suporte a PHP
- MySQL 8+

## Executando com Docker

1. Crie o arquivo de ambiente:

```bash
cp .env.example .env
```

2. Revise as variaveis do `.env`, principalmente as credenciais do banco.

3. Suba os containers:

```bash
docker compose up --build
```

4. Acesse a aplicacao:

- Aplicacao: `http://localhost:8080/app_bitstream/`
- MySQL: `localhost:3306`
- MQTT TCP: `localhost:1883`
- MQTT WebSocket: `ws://localhost:9001`

## Variaveis de ambiente

As principais variaveis estao em `.env.example`:

- `DB_HOST`: host do banco
- `DB_NAME`: nome do banco
- `DB_USER`: usuario da aplicacao no MySQL
- `DB_PASSWORD`: senha do usuario da aplicacao
- `MYSQL_ROOT_PASSWORD`: senha do root do MySQL
- `APP_NAME`: nome da aplicacao
- `APP_BASE_PATH`: caminho base da app, por padrao `/app_bitstream`
- `MQTT_PROTOCOL`: `ws` ou `wss`
- `MQTT_HOST`: host do broker MQTT
- `MQTT_PORT`: porta WebSocket do MQTT
- `MQTT_PATH`: path opcional do endpoint MQTT
- `MQTT_USERNAME`: usuario do broker
- `MQTT_PASSWORD`: senha do broker

## Login inicial

O banco inicializa automaticamente um usuario administrador:

- Usuario: `admin`
- Senha: `bitstream123`

## Banco de dados

Ao subir o ambiente com Docker, o script [`docker/mysql/init.sql`](C:\Repositories\app_bitstream\docker\mysql\init.sql) cria:

- o banco `bitstream`
- a tabela `users`
- a tabela `videos`
- o usuario administrador inicial

## Execucao sem Docker

Se preferir rodar sem containers:

1. Crie um banco MySQL chamado `bitstream`.
2. Execute o script SQL de inicializacao em [`docker/mysql/init.sql`](C:\Repositories\app_bitstream\docker\mysql\init.sql).
3. Configure acesso ao banco pelas variaveis de ambiente `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`.
4. Sirva o projeto em um caminho compatível com `/app_bitstream`.

Observacao: o codigo usa `/app_bitstream` em includes, redirecionamentos e assets. Se o projeto for publicado em outro path, ajuste `APP_BASE_PATH` e revise referencias fixas que dependem desse prefixo.

## Fluxo da aplicacao

- `index.php` redireciona para catalogo ou login conforme a sessao
- `configs/Router.php` recebe as acoes via query string
- `controllers/Controller.php` processa login, upload e operacoes de videos
- `public/js/app-config.js.php` expoe configuracoes da aplicacao e do MQTT para o frontend

## Desenvolvimento

- O container da aplicacao monta o repositorio local em `/var/www/html/app_bitstream`
- O Apache no container ja sobe com `mod_rewrite` habilitado
- Os uploads e alteracoes em codigo ficam refletidos imediatamente no bind mount local

## Observacoes

- Nao versione `.env` com credenciais reais
- O projeto depende de sessoes PHP para autenticacao
- O acesso MQTT no frontend e configurado dinamicamente via ambiente

## Documentacao complementar

Para detalhes de uso com containers, consulte [`DOCKER.md`](C:\Repositories\app_bitstream\DOCKER.md).
