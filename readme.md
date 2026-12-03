## Conceito

Ferramenta para auxiliar na verificação das disciplinas cursadas pelos alunos e no levantamento das pendências para a conclusão do seu curso. A ferramenta deve ser acessada pelo navegador com acesso restrito aos servidores do Serviço de Graduação, consultar o resumo escolar dos alunos pela replicação do Júpiter e fazer a comparação com um currículo previamente cadastrado.

## Justificativa

O sistema Júpiter não foi concebido para verificar as alterações que ocorrem dentro do mesmo currículo para anos diferentes de ingresso.

## Tela inicial

A ferramenta deve extrair dos dados do Júpiter de duas formas: individual, através do nº USP ou, por grupo de alunos, através da informação do ano de ingresso, curso e habilitação desejados. 

## Dados Júpiter

A Ferramenta deve coletar da replicação do Júpiter:

- Nº USP
- Nome
- Curso
- Habilitação
- Ano de ingresso
- Disciplinas com aprovação, com o respectivo número de créditos aula e trabalho.

## Currículo

Esses dados devem ser comparados com o currículo previamente cadastrado na ferramenta pelo Serviço de Graduação, que conterá:

- Curso
- Habilitação
- Ano de ingresso
- Disciplinas obrigatórias
- Disciplinas optativas eletivas
- Disciplinas da Faculdade de Educação (para cursos de licenciatura)
- Nº de créditos-aula exigidos em disciplinas optativas eletivas
- Nº de créditos-aula exigidos em disciplinas optativas livres

## Funcionalidades

- O aluno de Graduação pode acessar o sistema e ver as disciplinas que já cursou e as que faltam. :heavy_check_mark: 
- O Serviço de Graduação pode: 
    - Cadastrar os currículos de acordo com suas alterações ao longo dos anos. :heavy_check_mark: 
    - Cadastrar as equivalências entre as disciplinas. :heavy_check_mark: 
    - Cadastrar dispensas de disciplinas de um ano dentro de um currículo. :heavy_check_mark:
    - Buscar alunos pelo nº USP ou por parte do nome. :heavy_check_mark: 
    - Analisar alunos com dupla titulação (mais de uma habilitação ativa): a habilitação analisada é escolhida na tela do aluno; por padrão, a primeira com currículo cadastrado. :heavy_check_mark:
    - Emitir um relatório a ser entregue ao aluno em PDF. :heavy_check_mark:
    - Copiar a estrutura de disciplinas de um currículo já cadastrado. :heavy_check_mark: 
    - Copiar a estrutura de disciplinas (com equivalências para disciplinas Obrigatórias) do currículo atual no JupiterWeb. :heavy_check_mark: 
    - Emitir um relatório PDF com situação de todos os alunos de um currículo (tabela-resumo e a análise de cada aluno). :heavy_check_mark:

## Model

<img src="docs/model.png" width="80%" />

## Requisitos

- PHP 8.3 ou superior (Laravel 13), com as extensões padrão do Laravel e `php-curl`
- Composer 2
- Biblioteca PHP referente ao sgbd da base replicada (ex.: `php8.4-sybase`, que fornece o `pdo_dblib`)

## Procedimentos de deploy

```bash
composer install
cp .env.example .env
```

- Incluir a lib libxrender1

```bash
sudo apt-get install libxrender1
```

- Editar o arquivo .env (o `.env.example` documenta todas as variáveis)
    - Dados da conexão na base do sistema
    - Dados da conexão na base replicada (`REPLICADO_*`), incluindo o código da unidade em `REPLICADO_CODUNDCLG`
    - Credenciais da Senha Única (`SENHAUNICA_KEY`, `SENHAUNICA_SECRET`, `SENHAUNICA_CALLBACK_ID`); o callback é `APP_URL/callback`
    - Nº USP dos funcionários da secretaria / Serviço de Graduação em `SENHAUNICA_GERENTES` e da TI em `SENHAUNICA_ADMINS` (separados por vírgula)
    - Nº USP do aluno (desenvolvimento) para simular o acesso como aluno de Graduação
        - Em desenvolvimento: setar APP_ENV como dev e setar CODPES_ALUNO com o Nº USP do aluno
        - Em produção: setar APP_ENV como prd e deixar CODPES_ALUNO em branco
    - Credenciais do wsfoto
    - Prefixo dos códigos de disciplinas de graduação oferecidas da unidade
    - Quantidade mínima de caracteres digitados para busca por parte do nome
    - `APP_URL` com a URL pública do sistema (o laravel-usp-theme usa esse valor na tag `<base href>`; se estiver errado, os links do menu quebram)
    - `USP_THEME_SKIN` com o skin do laravel-usp-theme (padrão `uspdev`)
    - `LARAVEL_TOOLS_FORCAR_HTTPS=true` se o sistema roda atrás de um proxy HTTPS que fala HTTP com a aplicação

As diretivas específicas do sistema `CCG` estão documentadas em `config/ccg.php` e as do tema em `config/laravel-usp-theme.php` (menu, login/logout).

Acesso: só entram a secretaria (permissão `manager` do senhaunica-socialite, ou `admin`) e os alunos ativos de graduação da unidade. Os admins também têm a tela de usuários (`/senhaunica-users`) e o recurso de assumir identidade.

- Secretaria: além de `SENHAUNICA_GERENTES`, um admin pode dar a permissão `manager` a um usuário pela tela `/senhaunica-users`.
- Login local (opcional, `SENHAUNICA_ALLOWS_LOGINLOCAL=1`): permite entrar com e-mail e senha de um usuário local, criado por um admin em `/senhaunica-users`. Quem entra pela Senha Única não tem senha local.
    - O login local não passa pela restrição de acesso a secretaria e alunos (o listener `RestringeAcessoAoCcg` só roda no login pela Senha Única). Um usuário local sem a permissão `manager` entra, mas só vê a página inicial, porque as telas da secretaria são protegidas por `can:secretaria` nas rotas.
    - Para aplicar a mesma restrição no login local, registre um listener para o evento `Illuminate\Auth\Events\Login` com a regra de `RestringeAcessoAoCcg`.

- Configurações finais do framework e do sistema:

```bash
php artisan key:generate
php artisan migrate
```

### Atualizando uma instalação da versão Laravel 6

- Atualizar o PHP do servidor para 8.3 ou superior
- No `.env`, copiar os nºs USP de `CODPES_ADMINS` (não é mais usado) para `SENHAUNICA_GERENTES`; conferir `REPLICADO_CODUNDCLG`
- Rodar `composer install` e `php artisan migrate`: as migrations criam `users.codpes` (preenchido a partir do `id`, onde o sistema gravava o nº USP) e as tabelas de permissões
- Rodar `php artisan optimize:clear` para descartar config, rotas e views em cache da versão antiga

- Os assets do laravel-usp-theme são publicados automaticamente em `public/vendor/laravel-usp-theme` a cada `composer install`/`composer dump-autoload`. Para publicar manualmente:

```bash
php artisan vendor:publish --provider="Uspdev\UspTheme\ServiceProvider" --tag=assets --force
```

- Adicione permissão de escrita nas pastas `storage` e `bootstrap/cache`

Caso falte alguma dependência, siga as instruções do `composer`.

## Projetos utilizados

github: [uspdev/replicado](https://github.com/uspdev/replicado)

github: [uspdev/laravel-usp-theme](https://github.com/uspdev/laravel-usp-theme)

github: [uspdev/senhaunica-socialite](https://github.com/uspdev/senhaunica-socialite)

github: [uspdev/wsfoto](https://github.com/uspdev/wsfoto)

github: [uspdev/laravel-tools](https://github.com/uspdev/laravel-tools) (ícone de caixa de ferramentas no menu, só para admins: dados da aplicação, bibliotecas, logs e backup/restore do banco; o backup precisa do `mysqldump` no servidor e grava em `storage/app/laravel-db-snapshots`)

github: [laravel-snappy](https://github.com/barryvdh/laravel-snappy)


## Contribuindo com o projeto

### Passos iniciais

Siga o guia no site do [uspdev](https://uspdev.github.io/contribua)

### Padrões de Projeto

O código segue o padrão do Laravel, aplicado com o [Pint](https://laravel.com/docs/pint):

```bash
./vendor/bin/pint
```

### Testes

```bash
php artisan test
```
