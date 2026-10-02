🛒 CRUD-Produto — Sistema de Gerenciamento

Aplicação web desenvolvida em PHP para gerenciamento de produtos, fornecedores e usuários, utilizando banco de dados MySQL e interface baseada em Bootstrap.

O projeto foi desenvolvido com finalidade acadêmica e de aprendizado, permitindo praticar operações de CRUD (Create, Read, Update e Delete), integração com banco de dados, formulários, sessões, validações e organização de uma aplicação web em PHP.

🔗 Repositório: https://github.com/HugoBurch/Crud-Produto-Facul

📌 Sobre o projeto

O CRUD-Produto é um sistema de gerenciamento que permite cadastrar, consultar, editar e excluir informações relacionadas a produtos e fornecedores.

O projeto também possui um módulo de manutenção de usuários, permitindo cadastrar usuários, editar seus dados, redefinir senha e excluir usuários.

A página inicial index.php direciona o usuário para home.php, onde é carregada a interface principal do sistema. citeturn1view0turn2view0

A aplicação utiliza o banco de dados crudproduto e realiza consultas por meio de MySQLi e PDO, dependendo da funcionalidade utilizada. A listagem de produtos, por exemplo, consulta a tabela Produto utilizando MySQLi, enquanto a manutenção de usuários utiliza PDO e prepared statements. citeturn1view1turn3view1

✨ Funcionalidades

📦 Gerenciamento de produtos

O sistema possui funcionalidades para:

Cadastrar produtos.

Listar produtos.

Editar produtos.

Excluir produtos.

Visualizar informações dos produtos.

Trabalhar com preço e quantidade.

Registrar a data de cadastro.

A listagem apresenta campos como:

ID

Nome

Descrição

Preço

Quantidade

Data de cadastro

Também existem ações de Editar e Excluir para cada registro. citeturn1view1

🚚 Gerenciamento de fornecedores

O sistema possui um módulo específico para fornecedores.

Funcionalidades:

Cadastrar fornecedor.

Listar fornecedores.

Editar fornecedor.

Excluir fornecedor.

Informar nome.

Informar site.

Informar e-mail.

Informar estado/UF.

O formulário de cadastro de fornecedor utiliza validação de campos e mensagens de erro/sucesso através de sessão. citeturn3view2

👤 Manutenção de usuários

O projeto possui uma área dedicada ao gerenciamento de usuários.

Funcionalidades:

Listar usuários.

Cadastrar novo usuário.

Editar usuário.

Excluir usuário.

Redefinir senha.

Definir tipo de permissão.

Validar e-mail.

Verificar se o login já está sendo utilizado.

A listagem apresenta:

Informação

Descrição

Login

Identificação do usuário

Nome

Nome completo

E-mail

E-mail cadastrado

Permissão

Tipo de acesso

Também existem ações de edição, redefinição de senha e exclusão. citeturn3view1

🔐 Validações

O projeto possui validações nos formulários.

Usuários

Durante o cadastro de usuários:

O e-mail é validado.

A permissão precisa ser selecionada.

O login é verificado antes do cadastro.

Não é permitido cadastrar dois usuários com o mesmo login.

O cadastro utiliza prepared statements para consultar e inserir os dados no banco. citeturn3view3

Fornecedores

O formulário possui campos obrigatórios para nome e e-mail, além de seleção de estado. citeturn3view2

Produtos

Os formulários do módulo de produtos trabalham com informações como nome, descrição, preço e quantidade.

🗄️ Banco de dados

O projeto utiliza o banco:

crudproduto

A conexão aparece configurada localmente com:

host: localhost
usuário: root
senha: vazia

Essas configurações são utilizadas pelo ambiente de desenvolvimento local e devem ser ajustadas de acordo com a configuração do computador onde o projeto for executado. citeturn1view1turn3view1

Entre as tabelas utilizadas pelo código estão:

Produto
usuario

O projeto também possui o módulo de fornecedores. citeturn1view1turn3view1turn3view2

Importante: o repositório atualmente não contém um arquivo .sql de criação do banco. Para executar o sistema em outro computador, será necessário possuir/configurar o banco crudproduto com as tabelas esperadas pela aplicação.

🛠️ Tecnologias utilizadas

PHP — linguagem principal do backend.

MySQL — banco de dados utilizado no ambiente atual.

PDO — acesso ao banco e prepared statements em parte do sistema.

MySQLi — acesso ao banco em funcionalidades como a listagem de produtos.

HTML5 — estrutura das páginas.

CSS3 — personalização da interface.

Bootstrap — componentes e layout responsivo.

JavaScript — interações da interface.

PHP Sessions — armazenamento temporário de mensagens e dados de formulários.

Git/GitHub — controle de versão.

O header.php carrega arquivos locais do Bootstrap e um CSS próprio para a navegação. citeturn2view1

🧩 Estrutura e organização

O projeto possui uma estrutura baseada em páginas PHP específicas para cada operação.

Crud-Produto-Facul/
│
├── css/
│   ├── bootstrap.min.css
│   └── navbar.css
│
├── js/
│   └── arquivos JavaScript
│
├── index.php
├── home.php
│
├── header.php
├── footer.php
│
├── cadastrarProdutos.php
├── listarProdutos.php
├── salvarProduto.php
├── editarProdutoform.php
├── editarProduto.php
├── editarProdutoSalvar.php
├── excluirProdutoForm.php
├── excluirProduto.php
├── excluirProdutoConfirma.php
└── excluirProdutoExclusao.php
│
├── cadastrarFornecedor.php
├── listarFornecedores.php
├── salvarFornecedor.php
├── editarFornecedorform.php
├── editarFornecedor.php
├── editarFornecedorSalvar.php
├── excluirFornecedorValida.php
├── excluirFornecedorConfirma.php
└── excluirFornecedorExclusao.php
│
├── manutencaoUsuarios.php
├── salvarUsuario.php
├── atualizarUsuario.php
├── excluirUsuario.php
├── ressetarSenhaUsuario.php
│
└── sanitizar.php

A navegação principal do sistema disponibiliza links para Home, Produtos, Fornecedores e Usuários. citeturn2view1

🔄 Fluxo do sistema

O fluxo principal pode ser representado da seguinte maneira:

                    ┌───────────────┐
                    │   index.php   │
                    └───────┬───────┘
                            ↓
                    ┌───────────────┐
                    │   home.php    │
                    └───────┬───────┘
                            │
          ┌─────────────────┼─────────────────┐
          ↓                 ↓                 ↓
     ┌──────────┐     ┌────────────┐    ┌────────────┐
     │ Produtos │     │Fornecedores│    │  Usuários  │
     └────┬─────┘     └─────┬──────┘    └─────┬──────┘
          ↓                 ↓                 ↓
    Cadastrar           Cadastrar         Cadastrar
    Listar              Listar            Listar
    Editar              Editar            Editar
    Excluir             Excluir           Excluir
                                          Redefinir
                                            senha

🔁 CRUD

CRUD é a sigla para as quatro operações básicas de gerenciamento de dados:

Operação

Significado

No projeto

C

Create

Cadastrar

R

Read

Listar/consultar

U

Update

Editar/atualizar

D

Delete

Excluir

O projeto aplica esse conceito principalmente aos módulos de produtos, fornecedores e usuários.

🧹 Sanitização

O projeto possui o arquivo:

sanitizar.php

Ele é utilizado para tratar os dados recebidos dos formulários antes de serem processados.

Por exemplo, funcionalidades de usuário incluem:

include_once 'sanitizar.php';

$dadosform = sanitizar($_POST);

Isso faz parte da camada de tratamento dos dados recebidos pelos formulários. citeturn3view3

🔒 Observações de segurança

Este projeto possui finalidade acadêmica e apresenta práticas importantes, como:

Validação de e-mail.

Sanitização dos dados dos formulários.

Prepared statements com PDO.

Uso de sessões para mensagens e dados temporários.

Entretanto, algumas configurações ainda são adequadas principalmente para ambiente de desenvolvimento. Por exemplo, o código utiliza o usuário root e senha vazia no banco local. citeturn1view1turn3view1

Para uma aplicação de produção, seria recomendado também:

Utilizar usuário específico do banco.

Configurar senha forte.

Utilizar HTTPS.

Armazenar senhas com password_hash().

Validar e autorizar permissões no servidor.

Utilizar proteção CSRF nos formulários.

Centralizar as configurações de conexão.

Evitar expor mensagens detalhadas de erro do banco.

Separar melhor as responsabilidades entre apresentação, regras de negócio e acesso aos dados.

🚀 Como executar localmente

Pré-requisitos

Para executar o projeto, recomenda-se utilizar um ambiente como:

XAMPP

Apache

PHP

MySQL/MariaDB

Navegador web

1. Clone o repositório

git clone https://github.com/HugoBurch/Crud-Produto-Facul.git

2. Coloque o projeto no servidor local

No XAMPP, coloque a pasta dentro de:

htdocs/

Por exemplo:

C:\xampp\htdocs\Crud-Produto-Facul

3. Inicie o ambiente

No XAMPP, inicie:

Apache
MySQL

4. Configure o banco

Crie um banco chamado:

crudproduto

Depois, crie/importa as tabelas necessárias para o funcionamento da aplicação:

Produto
usuario
Fornecedor

Os nomes exatos de tabelas e campos devem corresponder às consultas utilizadas pelo código.

5. Acesse no navegador

http://localhost/Crud-Produto-Facul/

O index.php redireciona para home.php. citeturn1view0

🎓 Objetivos de aprendizagem

Este projeto permite praticar conceitos importantes de desenvolvimento web, como:

PHP.

HTML.

CSS.

JavaScript.

Bootstrap.

CRUD.

Banco de dados MySQL.

SQL.

PDO.

MySQLi.

Prepared Statements.

Sessões em PHP.

Validação de formulários.

Sanitização de dados.

Operações de inclusão, consulta, alteração e exclusão.

Organização de arquivos PHP.

Desenvolvimento de interfaces com Bootstrap.

📚 Contexto acadêmico

O projeto foi desenvolvido como atividade de aprendizado e prática de desenvolvimento web.

A aplicação reúne diferentes conceitos estudados durante o desenvolvimento, especialmente:

Frontend → PHP → Banco de Dados

Usuário
   ↓
Interface HTML/CSS/Bootstrap
   ↓
PHP
   ↓
PDO / MySQLi
   ↓
MySQL
   ↓
Banco de dados

👨‍💻 Autor

Hugo Burch

GitHub:

https://github.com/HugoBurch

📄 Licença

Projeto desenvolvido para fins acadêmicos e de aprendizado.