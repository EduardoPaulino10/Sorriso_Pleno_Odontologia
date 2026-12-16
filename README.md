# Sorriso Pleno Odontologia

Sistema de gerenciamento de uma clínica odontológica, desenvolvido como projeto acadêmico utilizando Laravel e PostgreSQL.

O objetivo é facilitar o controle de pacientes, produtos e serviços odontológicos e agendamentos.

## Tecnologias utilizadas

- PHP
- Laravel
- PostgreSQL
- HTML e CSS
- Laravel Sanctum
- API REST

## Funcionalidades

### Pacientes
- Cadastrar, consultar, editar e excluir pacientes.
- Pesquisar pacientes por nome ou CPF.
- Listar os registros com paginação.
- Validar os dados antes do cadastro.

### Produtos e serviços
- Cadastrar, consultar, editar e excluir produtos e serviços.
- Informar descrição, categoria e preço.
- Controlar a situação ativa ou inativa.
- Registrar duração de serviços e quantidade em estoque de produtos.
- Filtrar por tipo e categoria.
- Ordenar por preço.

### Agendamentos
- Cadastrar e consultar agendamentos.
- Selecionar o paciente e os produtos ou serviços.
- Informar data, horário e cadeira.
- Calcular automaticamente o valor total.
- Editar e cancelar agendamentos.
- Impedir agendamentos em horários já ocupados na mesma cadeira.
- Não permitir agendamentos em datas passadas.

## Banco de dados

O projeto utiliza PostgreSQL para armazenar as informações.

Principais tabelas:
- `users`
- `pacientes`
- `produtos`
- `agendamentos`
- `agendamento_produto`

O relacionamento entre agendamentos e produtos permite registrar os itens e suas quantidades e preços.

## Como executar o projeto

### 1. Clonar o repositório

```bash
git clone URL_DO_REPOSITORIO
```

Entre na pasta do projeto:

```bash
cd Sorriso_Pleno_Odontologia
```

### 2. Instalar as dependências

```bash
composer install
```

### 3. Configurar o ambiente

Crie o arquivo `.env` a partir do exemplo:

```bash
copy .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Configure no `.env` o acesso ao PostgreSQL, informando o nome do banco, usuário e senha.

### 4. Criar as tabelas

Crie previamente o banco de dados `sorriso_pleno` no PostgreSQL.

Depois execute:

```bash
php artisan migrate --seed
```

Esse comando cria as tabelas e executa os dados iniciais. Deve ser utilizado na instalação de um banco novo.

### 5. Iniciar o servidor

```bash
php artisan serve
```

Acesse:

http://127.0.0.1:8000

### Login

A interface web exige autenticação. Após executar `php artisan migrate --seed`, use o usuário criado pelo seeder:

- E-mail: `admin@sorrisopleno.com`
- Senha: `Senha123!`

A API REST possui login próprio em `POST /api/login` com as mesmas credenciais.

## API REST

A API utiliza Laravel Sanctum para autenticação por token.

### Autenticação

| Método | Rota | Descrição |
|---|---|---|
| POST | `/api/login` | Realizar login |
| POST | `/api/logout` | Encerrar sessão |
| GET | `/api/user` | Consultar usuário autenticado |

### Pacientes

| Método | Rota | Descrição |
|---|---|---|
| GET | `/api/pacientes` | Listar pacientes |
| POST | `/api/pacientes` | Cadastrar paciente |
| GET | `/api/pacientes/{id}` | Consultar paciente |
| PUT/PATCH | `/api/pacientes/{id}` | Atualizar paciente |
| DELETE | `/api/pacientes/{id}` | Excluir paciente |

### Produtos e serviços

| Método | Rota | Descrição |
|---|---|---|
| GET | `/api/produtos` | Listar produtos e serviços |
| GET | `/api/produtos/{id}` | Consultar produto ou serviço |

### Agendamentos

| Método | Rota | Descrição |
|---|---|---|
| GET | `/api/agendamentos` | Listar agendamentos |
| GET | `/api/agendamentos/{id}` | Consultar agendamento |
| POST | `/api/agendamentos` | Cadastrar agendamento |

As rotas protegidas exigem um token Bearer obtido pelo login.

### Respostas HTTP

A API utiliza códigos HTTP para indicar o resultado das requisições, como:

- `200`: operação realizada com sucesso.
- `201`: registro criado.
- `401`: usuário não autenticado.
- `404`: registro não encontrado.
- `422`: dados inválidos ou conflito de horário.

## Segurança e validações

O projeto utiliza:
- Form Requests para validar os dados recebidos.
- Proteção CSRF nos formulários.
- Eloquent ORM para trabalhar com o banco de dados.
- Proteção de rotas com Laravel