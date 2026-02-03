# Gerador de QR Code em PHP

Este é um projeto de teste para a matéria de PHP, que consiste em uma aplicação web para gerar e listar QR codes. A aplicação foi desenvolvida seguindo o padrão MVC e utiliza um banco de dados MySQL para persistência dos dados.

## Tecnologias Utilizadas

*   **Backend:** PHP 8+
*   **Gerenciador de Dependências:** Composer
*   **Banco de Dados:** MySQL com PDO
*   **Bibliotecas PHP:**
    *   `endroid/qr-code`: para a geração dos QR codes.
    *   `vlucas/phpdotenv`: para gerenciar variáveis de ambiente.
*   **Frontend:** Bootstrap 5

## Estrutura do Projeto

O projeto segue uma estrutura MVC (Model-View-Controller) básica:

*   `/public`: Pasta raiz do servidor, contém o `index.php` (Front Controller).
*   `/src`: Contém o código-fonte da aplicação.
    *   `/Controller`: Controladores que gerenciam a lógica da requisição.
    *   `/Model`: Modelos que interagem com o banco de dados.
    *   `/View`: Arquivos de template (HTML com PHP).
*   `/config`: Arquivos de configuração.
*   `/bin`: Scripts de linha de comando, como o setup do banco de dados.
*   `.env`: Arquivo local para variáveis de ambiente (credenciais de DB).

## Como Executar

1.  **Clone o Repositório**
    ```bash
    git clone <url-do-seu-repositorio>
    cd <pasta-do-projeto>
    ```

2.  **Instale as Dependências**
    ```bash
    composer install
    ```

3.  **Configure o Ambiente**
    *   Copie o arquivo `.env.example` para um novo arquivo chamado `.env`.
    *   Edite o `.env` com as credenciais do seu banco de dados MySQL local.

4.  **Configure o Banco de Dados**
    *   Execute o script de setup para criar o banco de dados e a tabela `qrcodes`:
    ```bash
    php bin/setup.php
    ```

5.  **Inicie o Servidor**
    *   Use o script do Composer para iniciar o servidor local:
    ```bash
    composer serve
    ```

6.  Abra seu navegador e acesse `http://localhost:8000`.

---

*Este projeto foi desenvolvido com o auxílio do Gemini, uma ferramenta de IA do Google, como um teste para explorar suas capacidades de geração de código, refatoração e implementação de melhores práticas em um projeto PHP.*
