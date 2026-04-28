# Desafio Laravel

Este repositorio foi criado por mim como um desafio tecnico em Laravel 12 com Inertia + Vue.

Ele foi pensado para avaliar e treinar habilidades praticas de desenvolvimento, incluindo ORM, API REST, evolucao de features e interface com Vue.

Tambem e um desafio publico para qualquer pessoa que queira praticar para entrevistas tecnicas com Laravel.

## Requisitos

- PHP 8.2+
- Composer
- Node.js 20+
- npm
- Docker e Docker Compose

## Setup

1. Instale as dependencias do PHP:

```bash
composer install
```

2. Instale as dependencias do frontend:

```bash
npm install
```

3. Crie o arquivo de ambiente se ele ainda nao existir:

```bash
cp .env.example .env
```

4. Gere a chave da aplicacao, se necessario:

```bash
php artisan key:generate
```

## Banco de dados local com Postgres

O projeto inclui um `docker-compose.yml` para subir um Postgres local usando os valores definidos no `.env`.

Configuracao atual esperada no `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5501
DB_DATABASE=desafio_laravel
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

Suba o banco local:

```bash
docker compose up -d postgres
```

Para parar o banco:

```bash
docker compose down
```

## Migracoes e seed

Aplique as migracoes:

```bash
php artisan migrate
```

Carregue os dados iniciais, incluindo cerca de 30 veiculos:

```bash
php artisan db:seed
```

Se quiser recriar tudo do zero:

```bash
php artisan migrate:fresh --seed
```

## Rodando localmente

### Opcao 1: rodar backend e frontend separadamente

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

A aplicacao ficara disponivel em `http://localhost:8000`.

### Opcao 2: rodar o ambiente de desenvolvimento do Composer

```bash
composer run dev
```

Esse comando sobe ao mesmo tempo:

- servidor Laravel
- listener da fila
- logs com Pail
- Vite

## Build de producao local

```bash
npm run build
```

## Testes

Rodar toda a suite:

```bash
php artisan test
```

Rodar apenas o teste da API de veiculos:

```bash
php artisan test --filter=VehicleApiTest
```

## Endpoints principais

API REST de veiculos sem autenticacao:

- `GET /api/vehicles`
- `POST /api/vehicles`
- `GET /api/vehicles/{vehicle}`
- `PUT /api/vehicles/{vehicle}`
- `PATCH /api/vehicles/{vehicle}`
- `DELETE /api/vehicles/{vehicle}`

A tela inicial lista os veiculos em:

- `GET /`
