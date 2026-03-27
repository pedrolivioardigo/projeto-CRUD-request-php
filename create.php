<?php 
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $assunto = $_POST['assunto']; // Captura o assunto
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO itens (nome, assunto, descricao) VALUES (:nome, :assunto, :descricao)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(['nome' => $nome, 'assunto' => $assunto, 'descricao' => $descricao])) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head><title>Adicionar Novo Item</title></head>
<body>
    <h1>Cadastrar Novo Item</h1>
    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>
        
        <label>Assunto:</label><br>
        <input type="text" name="assunto" required><br><br> 
        
        <label>Descrição:</label><br>
        <textarea name="descricao" rows="4"></textarea><br><br>
        
        <button type="submit">Salvar Item</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>
