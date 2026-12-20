# FitFlow OS

Aplicação web instalável (PWA) que organiza a rotina diária à volta dos horários fixos e dos objetivos de saúde de cada pessoa, com ou sem acompanhamento de um nutricionista.

Projeto Final do CTeSP em Desenvolvimento de Software — ISTEC Porto, 2026/27.
Autor: Daniel Lourival Souza da Silva (n.º 2025057)

## Estrutura

| Pasta | Conteúdo |
|---|---|
| `frontend/` | Interface em React (Vite), PWA |
| `backend/` | API em Laravel (PHP) |
| `docs/` | Relatório e diagramas |

## Tecnologias

React · Laravel · MySQL · Laravel Sanctum · Laravel Socialite (Google) · Open Food Facts API

## Como correr

### Back-end
    cd backend
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate
    php artisan serve

### Front-end
    cd frontend
    npm install
    npm run dev