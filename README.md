# Orquestração de Múltiplos Serviços com Docker Compose

Este projeto demonstra a construção e orquestração de uma infraestrutura de múltiplos serviços utilizando **Docker** e **Docker Compose**. O ambiente simula uma arquitetura de microsserviços do mundo real, com separação clara de responsabilidades, redes isoladas e comunicação otimizada através de um proxy reverso.

## 🚀 Arquitetura e Stack Tecnológica

O projeto é composto por 4 contêineres principais:

* **Nginx (Web Server & Proxy Reverso):** Atua como porta de entrada da aplicação. Serve os arquivos estáticos do frontend e roteia requisições dinâmicas de `/api/*` de forma transparente para o backend.
* **PHP-FPM (Frontend):** Processa o código da interface de usuário, gerando páginas dinâmicas estilizadas com Tailwind CSS.
* **FastAPI / Python (Backend):** Uma API RESTful moderna e de alta performance responsável pelas regras de negócio e comunicação com o banco de dados.
* **MySQL 8.0 (Banco de Dados):** Banco de dados relacional isolado na rede interna, com volume persistente e script de inicialização (`seed`) automático.

## ✨ Principais Funcionalidades de Infraestrutura

* **Isolamento de Redes:** Utilização de duas redes virtuais (`frontend_net` e `backend_net`). O banco de dados fica inacessível para o Nginx/PHP, aumentando a segurança.
* **Healthchecks:** O backend possui uma dependência condicional (`service_healthy`) em relação ao banco de dados, garantindo que a API só inicie quando o banco estiver 100% pronto para aceitar conexões.
* **Proxy Reverso:** O Nginx elimina a necessidade de expor portas extras do backend, centralizando o tráfego HTTP.
* **Hot Reload:** O backend em Python utiliza mapeamento de volumes (Bind Mounts) para refletir alterações de código em tempo real, sem necessidade de reconstruir a imagem durante o desenvolvimento.
* **Segurança de Credenciais:** Nenhuma senha ou chave de acesso é exposta no código-fonte, utilizando o padrão de injeção por variáveis de ambiente (`.env`).

## 📁 Estrutura do Projeto

```text
.
├── backend/
│   ├── app/
│   │   └── main.py          # Código-fonte da API
│   ├── Dockerfile           # Receita da imagem do Backend
│   └── requirements.txt     # Dependências do Python
├── frontend/
│   ├── public/
│   │   └── index.php        # Interface do usuário (PHP + Tailwind)
│   └── nginx/
│       └── default.conf     # Regras de roteamento e proxy do Nginx
├── database/
│   └── init.sql             # Script de criação de tabelas e carga inicial
├── docker-compose.yml       # Orquestrador principal dos serviços
└── .env.example             # Template de variáveis de ambiente