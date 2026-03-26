# Agenda PHP Skeleton

Projeto inicial de agenda partilhada em PHP/MySQL para marcação, desmarcação e gestão de compromissos por vários funcionários.

## Requisitos
- PHP 8.1+
- MySQL 8+
- Extensão PDO MySQL
- Apache/Nginx

## Estrutura
- `public/` ponto de entrada web
- `src/` lógica da aplicação
- `templates/` views PHP
- `config/` configuração
- `database/schema.sql` estrutura inicial da base de dados

## Setup rápido
1. Copie `.env.example` para `.env`
2. Ajuste as credenciais da base de dados
3. Importe `database/schema.sql`
4. Aponte o document root para `public/`

## Funcionalidades já preparadas
- Login básico
- Dashboard inicial
- Estrutura MVC simples
- CSRF helper
- Sessões
- Conexão PDO
- Tabelas para users, technicians, clients, appointments e logs

## Próximos passos sugeridos
- CRUD de compromissos
- Calendário semanal/mensal com FullCalendar
- Permissões por perfil
- Filtros por técnico/estado/zona
- Exportação Excel/CSV
