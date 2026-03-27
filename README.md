# CRUD Simples em PHP

Este projeto é um CRUD básico desenvolvido com PHP e MySQL.

## Como rodar o projeto:
1. Clone este repositório.
2. Coloque a pasta no `htdocs` do seu XAMPP.
3. Importe o banco de dados:
   - Abra o phpMyAdmin.
   - Crie um banco chamado `crud_php_db`.
   - Execute o SQL:
     ```sql
     CREATE TABLE itens (
         id INT AUTO_INCREMENT PRIMARY KEY,
         nome VARCHAR(100) NOT NULL,
         assunto VARCHAR(100),
         descricao TEXT,
         criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     );
     ```
4. Acesse `http://localhost/meu-crud-php/index.php`.

git init
git add .
git commit -m "CRUD completo com campo assunto e README finalizado"

git branch -M main
git push -u origin main