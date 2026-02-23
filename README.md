# Hospital UFPEL

Sistema de gestão hospitalar desenvolvido com Laravel 11, PHP e PostgreSQL.

Esta aplicação gerencia o fluxo de pacientes, consultas, exames, triagens e internações em um ambiente hospitalar, englobando também o cadastro do corpo clínico e estrutura física do hospital.

## 🚀 Funcionalidades (Módulos)

- **Corpo Clínico e Funcionários:**
    - `Médicos`: Gestão de médicos, CRM, especialidades e alocação por departamento.
    - `Enfermeiros`: Gestão de enfermeiros, COREN e alocação em enfermarias.
- **Estrutura Hospitalar:**
    - `Departamentos`: Segmentação do hospital estruturalmente.
    - `Enfermarias`: Gestão de leitos e capacidade de internação, submetidos a um departamento.
- **Atendimento ao Paciente:**
    - `Pacientes`: Cadastro de pacientes, histórico de doenças e tipo sanguíneo.
    - `Consultas`: Registro de consultas médicas e prescrição de medicamentos.
    - `Triagens (Protocolo de Manchester)`: Sistema integrado com uma function PostgreSQL (`fn_classificar_urgencia`) para sugerir a prioridade de atendimento baseado no histórico e sintomas do paciente (cores: Vermelho, Laranja, Amarelo, Verde, Azul).
    - `Exames`: Emissão de laudos e resultados de exames solicitados por médicos ou pacientes.
    - `Internações`: Admissão de pacientes em leitos (enfermarias), com rastreamento integral da chefia de enfermagem. Possui auditoria automática no banco de dados através da trigger `trg_log_nova_internacao`.
- **Apoio Clínico:**
    - `Medicamentos`: Catálogo de princípios ativos, fabricantes e dosagens para serem receitados nas consultas.
    - `Especialidades`: Catálogo de especialidades médicas (relacionamento _many-to-many_ com médicos).

## 🛠️ Tecnologias Utilizadas

- **Backend:** Laravel 11 e PHP 8.2+
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js
- **Banco de Dados:** PostgreSQL (Uso extensivo de _Stored Procedures/Functions_, _Triggers_ e customização de chaves primárias textuais como CPFs)
- **Asset Bundling:** Vite

## ⚙️ Pré-requisitos

Para rodar este projeto, você precisará ter instalado em sua máquina:

- [PHP](https://www.php.net/downloads) (>= 8.2)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/en/) & NPM
- [PostgreSQL](https://www.postgresql.org/) (Para rodar totalmente o sistema com as restrições e triggers construídas, o SGDB deve ser o Postgres)

## 📦 Como Instalar e Rodar Localmente

1. **Clone o repositório:**

    ```bash
    git clone https://github.com/NicolasMattozo/hospital-ufpel.git
    cd hospital-ufpel
    ```

2. **Instale as dependências do PHP (Composer):**

    ```bash
    composer install
    ```

3. **Instale as dependências de Frontend (NPM):**

    ```bash
    npm install
    ```

4. **Configure o arquivo de ambiente (`.env`):**
    - Copie o arquivo `.env.example` para `.env`:

    ```bash
    cp .env.example .env
    ```

    - Gere a _application key_:

    ```bash
    php artisan key:generate
    ```

    - Abra o `.env` e configure as credenciais do seu banco de dados PostgreSQL (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

5. **Execute as Migrações do Banco de Dados:**
   (Nota: Certifique-se de importar/criar as _functions_ e _triggers_ como a `fn_classificar_urgencia` diretamente no banco caso não estejam no sistema de migrations nativo).

    ```bash
    php artisan migrate
    ```

6. **Inicie os servidores locais:**
    - Em um terminal, rode o backend:

    ```bash
    php artisan serve
    ```

    - Em outro terminal, rode o Vite para compilar os assets css/js em tempo real:

    ```bash
    npm run dev
    ```

7. **Acesse a aplicação no navegador:**
    - Acesse: `http://localhost:8000`

## 🔒 Segurança

Por necessidade deste projeto específico de modelagem de dados, as rotas relativas a autenticação de login (Laravel Breeze/Auth) foram removidas para agilizar o acesso livre e foco operacional na interface de crud das entidades interligadas neste escopo hospitalar.

---

Desenvolvido como projeto prático universitário/institucional (UFPEL).
