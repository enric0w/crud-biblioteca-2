# Biblioteca CRUD

## Descrição
Este projeto é uma aplicação CRUD (Criar, Ler, Atualizar, Excluir) para gerenciar uma biblioteca. Ele permite o gerenciamento de autores, livros, leitores e empréstimos, utilizando PHP e XAMPP.

## Estrutura do Banco de Dados
O banco de dados é composto por quatro tabelas:
- **autores**: id_autor, nome, nacionalidade, ano_nascimento.
- **livros**: id_livro, titulo, genero, ano_publicacao, id_autor (FK).
- **leitores**: id_leitor, nome, email, telefone.
- **emprestimos**: id_emprestimo, id_livro (FK), id_leitor (FK), data_emprestimo, data_devolucao.

## Requisitos
- Um autor pode ter vários livros, mas um livro pertence a apenas um autor.
- Um livro só pode ser emprestado se não houver outro empréstimo ativo (sem data de devolução).
- O ano de publicação do livro deve ser maior que 1500 e menor ou igual ao ano atual.
- A data de devolução não pode ser anterior à data de empréstimo.
- Cada leitor pode ter no máximo 3 empréstimos ativos ao mesmo tempo.

## Funcionalidades
- Criar, listar (com filtros e paginação), atualizar e excluir registros em cada tabela.
- Filtrar livros por gênero, autor ou ano.
- Listar empréstimos ativos e concluídos separadamente.
- Listar todos os livros emprestados a um leitor específico.

## Instruções para Execução

### Rodando no XAMPP
1. Baixe e instale o XAMPP em seu computador.
2. Inicie o servidor Apache e MySQL pelo painel de controle do XAMPP.
3. Coloque a pasta `biblioteca-crud` dentro da pasta `htdocs` do XAMPP.

### Configurando a Conexão com o Banco de Dados
1. Abra o arquivo `src/config/database.php`.
2. Configure as variáveis de conexão com o banco de dados:
   - `$host`: geralmente `localhost`.
   - `$username`: seu nome de usuário do MySQL (padrão é `root`).
   - `$password`: sua senha do MySQL (padrão é vazia).
   - `$dbname`: nome do banco de dados que você irá criar.

### Executando os Scripts
1. Acesse o phpMyAdmin através do navegador em `http://localhost/phpmyadmin`.
2. Crie um novo banco de dados com o nome que você configurou em `database.php`.
3. Importe o arquivo `db/db.sql` para criar as tabelas e popular o banco de dados.

### Testando Cada CRUD
- Acesse `http://localhost/biblioteca-crud/src/index.php` para interagir com a aplicação.
- Utilize as funcionalidades de cada controlador para testar a criação, leitura, atualização e exclusão de registros nas tabelas.

## Contribuições
Sinta-se à vontade para contribuir com melhorias ou correções.