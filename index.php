<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link href="https://cdn.jsdelivr.net" rel="stylesheet">
    
    <title>Lista de Itens</title></head>
<body>
    <h1>Itens Cadastrados</h1>
    <a href="create.php">Adicionar Novo Item</a>
    <table border="1" style="margin-top: 20px; width: 100%; text-align: left;">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Assunto</th> 
            <th>Descrição</th>
            <th>Ações</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM itens");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['assunto']}</td> 
                    <td>{$row['descricao']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}'>Editar</a> | 
                        <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Tem certeza?')\">Excluir</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
