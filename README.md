# 💰 MelloTech Wallet

![Next.js](https://img.shields.io/badge/Next.js-000000?style=for-the-badge&logo=nextdotjs&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

Uma carteira financeira moderna e robusta, desenvolvida com foco em **DDD (Domain-Driven Design)**, **SOLID** e uma experiência de usuário premium.

## ✨ Funcionalidades

- **🔐 Autenticação Segura**: Cadastro e login utilizando Laravel Sanctum.
- **💸 Operações Financeiras**:
  - **Depósito**: Adicione saldo à sua conta (mesmo se estiver negativa).
  - **Transferência**: Envie dinheiro para outros usuários com validação em tempo real.
  - **Estorno**: Reversão de transações com correção automática de saldo.
- **📊 Histórico Detalhado**: Acompanhamento completo de todas as entradas e saídas.
- **🛡️ Auditoria (Observabilidade)**: Todas as transações e estornos são registrados em um log de auditoria via Observers.
- **🎨 UI Premium**: Interface em modo escuro com design moderno, glassmorphism e micro-animações.

## 🏗️ Arquitetura e Padrões

O projeto foi construído seguindo rigorosos padrões de desenvolvimento:
- **DDD (Domain-Driven Design)**: Camadas de Domínio, Repositórios, Serviços e Aplicação bem definidas.
- **SOLID**: Princípios de responsabilidade única, inversão de dependência e extensibilidade.
- **Clean Code**: Código legível e de fácil manutenção.
- **Dockerized**: Ambiente isolado para evitar problemas de dependências locais.
- **Padrões Implementados**:
  - **DTOs (Data Transfer Objects)**: Camada de transporte de dados entre camadas para evitar vazamento de modelos.
  - **Value Objects**: Uso de objetos imutáveis como `Amount` para garantir integridade monetária.
  - **Custom Domain Exceptions**: Tratamento de erros de negócio sem depender de exceções genéricas do framework.
  - **FormRequests & API Resources**: Validação rigorosa e padronização total do JSON de saída.
  - **Idempotency Mechanism**: Uso do header `X-Idempotency-Key` para evitar duplicidade de transações em POST requests.

## 🚀 Como Instalar e Rodar

### Pré-requisitos
- Docker e Docker Compose instalados.

### Passo a Passo

1. **Clonar o Repositório**:
   ```bash
   git clone <url-do-repositorio>
   cd pagina-financeiro
   ```

2. **Subir os Containers**:
   ```bash
   docker compose up -d --build
   ```

3. **Configurar o Backend**:
   O Docker já faz a maior parte do trabalho, mas você pode garantir que as dependências e o banco estejam prontos:
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan migrate --seed
   ```

4. **Acessar o Sistema**:
   - **Frontend**: [http://localhost:3000](http://localhost:3000)
   - **Backend API**: [http://localhost:8000](http://localhost:8000)

## 💎 Qualidade de Código

Para elevar o nível do projeto, foi incluída uma suíte de análise estática e refatoração automática:

- **🎨 Laravel Pint**: Garante que o código siga o padrão PSR-12 e o estilo Laravel.
  ```bash
  docker compose exec app composer lint
  ```
- **🔍 PHPStan (Larastan)**: Análise estática de tipos para evitar erros de runtime (Level 5).
  ```bash
  docker compose exec app composer analyze
  ```
- **🛠️ Rector**: Refatoração automática para utilizar as melhores práticas do PHP 8.3 e Laravel 11.
  ```bash
  docker compose exec app composer rector
  ```
- **👮 PHPCS**: Linting de estilo seguindo rigorosamente o padrão PSR-12.
  ```bash
  docker compose exec app composer style-check
  ```
- **🚀 PHPCBF**: Automação de correções de estilo para PHPCS.
  ```bash
  docker compose exec app composer style-fix
  ```

## 🧪 Rodando Testes

Para garantir a integridade das regras de negócio:
```bash
docker compose exec app php artisan test
```
