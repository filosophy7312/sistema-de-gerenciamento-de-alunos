<div align="center">
  <img src="public/assets/favicon.svg" width="64" height="64" alt="Ícone do Caderno">
  <h1>Caderno</h1>
  <p>Cadastro de alunos para a secretaria escolar</p>
  <a href="https://hub.docker.com/_/php"><img src="https://img.shields.io/badge/PHP-8.4-555B94?logo=php&amp;logoColor=white" alt="PHP 8.4"></a>
  <a href="https://hub.docker.com/_/mysql"><img src="https://img.shields.io/badge/MySQL-8.4-235F73?logo=mysql&amp;logoColor=white" alt="MySQL 8.4"></a>
  <a href="https://httpd.apache.org/"><img src="https://img.shields.io/badge/Apache-HTTP%20Server-A52447?logo=apache&amp;logoColor=white" alt="Apache HTTP Server"></a>
  <a href="https://docs.docker.com/compose/"><img src="https://img.shields.io/badge/Docker-Compose-1268AA?logo=docker&amp;logoColor=white" alt="Docker Compose"></a>
  <a href="https://developer.mozilla.org/pt-BR/docs/Web/HTML"><img src="https://img.shields.io/badge/HTML-5-B93E21?logo=html5&amp;logoColor=white" alt="HTML5"></a>
  <a href="https://developer.mozilla.org/pt-BR/docs/Web/CSS"><img src="https://img.shields.io/badge/CSS-Responsivo-6048AC?logo=css&amp;logoColor=white" alt="CSS responsivo"></a>
  <p>
    <a href="#como-rodar">Rodar com Docker</a> ·
    <a href="#arquitetura">Arquitetura</a> ·
    <a href="#banco-de-dados">Banco de dados</a> ·
    <a href="#demonstração">Vídeo demonstrativo</a>
  </p>
</div>

<img src="docs/interface.png" alt="Painel Caderno com cartões de resumo, busca, filtro de situação e lista de alunos fictícios">

Projeto avaliativo de Desenvolvimento Web da EETEPA. O sistema cadastra, lista, edita e exclui alunos, com busca por nome, matrícula, e-mail ou turma e filtro por situação. A interface se adapta a telas pequenas e pede confirmação antes de excluir um cadastro.

## Como rodar

Os comandos abaixo usam Docker Desktop no Windows ou macOS, ou Docker Engine com Compose no Linux.

```bash
git clone https://github.com/filosophy7312/sistema-de-gerenciamento-de-alunos.git
cd sistema-de-gerenciamento-de-alunos
docker compose up -d --build --wait
```

Abra [o Caderno no navegador](http://127.0.0.1:8080). A lista começa vazia. Use **Novo aluno** para incluir o primeiro cadastro.

<details>
<summary>Porta alternativa, configuração e logs</summary>

Copie `.env.example` para `.env` se quiser personalizar a porta ou as credenciais do ambiente local. No PowerShell, use `Copy-Item .env.example .env`. Em Linux ou macOS, use `cp .env.example .env`. Se a porta 8080 estiver ocupada, defina `APP_PORT=8081` e execute novamente `docker compose up -d --build --wait`.

Use `docker compose ps` para acompanhar os serviços e `docker compose logs web db` para consultar os logs. O Compose inicia o Apache quando o MySQL aceita uma consulta à tabela `students`. [Documentação do Docker Compose](https://docs.docker.com/compose/how-tos/startup-order/)

Use `docker compose down` para parar os containers e manter os cadastros no volume do MySQL. As credenciais e o banco inicial são configurados na criação de um volume novo. O projeto foi configurado para rodar na sua máquina, com acesso pelo endereço local.

</details>

## Arquitetura

```mermaid
flowchart LR
    Browser["Navegador"] --> Entry["public/index.php"]
    Entry --> Controller["StudentController"]
    Controller --> Views["Views PHP"]
    Controller --> Service["StudentService"]
    Service --> Contract["StudentRepository"]
    PDO["PdoStudentRepository"] -. implementa .-> Contract
    PDO --> DB[("MySQL")]
```

| Camada | Responsabilidade |
| --- | --- |
| [Domínio](src/Domain) | Entidade `Student` e contrato de persistência `StudentRepository`. |
| [Aplicação](src/Application) | `StudentService` valida os dados e executa os casos de uso por meio do contrato. |
| [Apresentação](src/Presentation) | O controlador trata as requisições e as views renderizam a interface em HTML. |
| [Infraestrutura](src/Infrastructure) | O repositório implementa o contrato com PDO e consultas parametrizadas ao MySQL. |
| [Entrada pública](public/index.php) | O ponto de entrada conecta as camadas e encaminha a requisição ao controlador. |

No MVC, o **Model** reúne a entidade e as operações da aplicação, a **View** apresenta os dados e o **Controller** coordena o fluxo HTTP. A separação segue Clean Architecture ao fazer a aplicação depender do contrato do domínio. O ponto de entrada escolhe a implementação concreta do banco.

<details>
<summary>Entenda o fluxo de um cadastro</summary>

1. O formulário envia um `POST`. O controlador verifica o token CSRF e coleta os campos.
2. O serviço valida os dados e entrega a entidade `Student` ao repositório.
3. O repositório usa `PDO::prepare` e executa o `INSERT` com os valores como parâmetros. O MySQL aplica a restrição de matrícula única.
4. Após salvar, o controlador redireciona à lista com uma confirmação. Quando há erro de validação, o formulário mantém os campos preenchidos para correção.

</details>

## Banco de dados

O Docker aplica o [arquivo SQL](database/schema.sql) ao criar o volume pela primeira vez. A tabela `students` usa `id` como chave primária e guarda `name`, `enrollment`, `email`, `class_name` e `status`. A coluna `enrollment` tem restrição de unicidade e `status` aceita os valores `active` e `inactive`.

<details>
<summary>Consultar a tabela pelo terminal</summary>

Com as configurações padrão, abra o cliente MySQL e informe a senha local `caderno_local` quando solicitado.

```bash
docker compose exec db mysql -u caderno_app -p caderno
```

```sql
DESCRIBE students;
SELECT id, enrollment, class_name, status FROM students ORDER BY id;
```

</details>

## Demonstração

[Baixar o vídeo demonstrativo em MP4](https://raw.githubusercontent.com/filosophy7312/sistema-de-gerenciamento-de-alunos/main/docs/demonstracao.mp4). O vídeo tem narração em português, texto na tela e exemplos fictícios. Ele mostra o objetivo do sistema, o CRUD, a tabela no MySQL e a gravação de dados no código PHP.

<details>
<summary>Roteiro para reproduzir o CRUD</summary>

1. Clique em **Novo aluno** e salve `Helena Ávila`, matrícula `WEB-027`, e-mail `helena@example.com` e turma `Desenvolvimento Web A`.
2. Busque por `helena avila` e confirme que o registro aparece.
3. Clique no lápis, altere a turma para `Desenvolvimento Web B`, mude a situação para **Inativo** e salve.
4. Clique na lixeira. Use **Cancelar** para verificar que o cadastro permanece, depois volte e confirme **Excluir cadastro**.
5. Confira a mensagem de sucesso e a lista atualizada.

</details>

## Histórico do projeto

Os commits seguem o formato `tipo(escopo): descrição` de Conventional Commits. O tipo `feat` identifica a implementação do sistema e `docs` reúne a documentação e a demonstração. [Especificação de Conventional Commits](https://www.conventionalcommits.org/pt-br/v1.0.0/)
