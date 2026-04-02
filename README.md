<p align="center">
  <br>
  <img src="./public/logo.svg" width="120" alt="Authics Logo">
  <h1 align="center">Authics</h1>
  <p align="center">
    <strong>Sistema de autenticação de usuários com Laravel e Livewire Volt.</strong>
  </p>
  <p align="center">
    <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13"></a>
    <a href="https://livewire.laravel.com/"><img src="https://img.shields.io/badge/Livewire_Volt-4-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 4 Volt"></a>
    <a href="https://tailwindcss.com/"><img src="https://img.shields.io/badge/TailwindCSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="TailwindCSS"></a>
    <a href="https://frankenphp.dev/"><img src="https://img.shields.io/badge/FrankenPHP-00ADD8?style=for-the-badge&logo=go&logoColor=white" alt="FrankenPHP"></a>
    <a href="https://pestphp.com/"><img src="https://img.shields.io/badge/PEST-F9D242?style=for-the-badge&logo=php&logoColor=black" alt="PEST"></a>
  </p>
</p>

---

## Sobre o Projeto

**Authics** é uma aplicação de autenticação de usuários construída com **Laravel 13**, **Livewire Volt** e **Tailwind CSS**. O projeto permite que um usuário se cadastre, faça login, edite seus dados pessoais e faça upload de foto de perfil.

### Funcionalidades
- **Cadastro** com Nome, E-mail, Senha e Confirmação de Senha
- **Login e Logout** com proteção contra brute-force (Rate Limiting)
- **Edição de Perfil**: Nome, E-mail e Senha
- **Upload de Foto de Perfil** com armazenamento local
- **Validações**: E-mail duplicado em tempo real, senhas fortes, campos obrigatórios
- **Middleware**: Rotas protegidas com `auth`, `verified` e `guest`
- **Componentes Blade** reutilizáveis para inputs, botões, navbar e footer

### Arquitetura
- **Service-Repository Pattern**: Lógica de negócios isolada em `App\Services`, acesso a dados em `App\Repositories`
- **Livewire Volt**: Componentes single-file com PHP + Blade integrados
- **PEST PHP**: Suite de testes unitários e de feature

---

## Como Rodar o Projeto

### Pré-requisitos
- PHP 8.2+
- Composer
- Node.js / npm
- MySQL ou SQLite

### Instalação

```bash
# 1. Instalar dependências
composer install
npm install && npm run build

# 2. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 3. Configurar banco de dados no .env e rodar migrations
php artisan migrate

# 4. Criar link simbólico para storage (upload de fotos)
php artisan storage:link

# 5. Iniciar o servidor
php artisan serve
```

Acesse: **http://localhost:8000**

### Via Docker (FrankenPHP)

```bash
cp .env.example .env
docker-compose up -d --build
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate
docker-compose exec app php artisan storage:link
```

Acesse: **http://localhost:8000**

---

## Testes

```bash
# Rodar toda a suite de testes
./vendor/bin/pest

# Via Docker
docker-compose exec app ./vendor/bin/pest
```

Os testes cobrem:
- **Feature**: Registro, Login, Logout, Atualização de perfil, Troca de senha
- **Unit**: AuthService, RegistrationService, UserRepository
