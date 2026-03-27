<?php
include 'db.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM itens WHERE id = :id");
$stmt->execute(['id' => $id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $assunto = $_POST['assunto'];
    $descricao = $_POST['descricao'];

    $sql = "UPDATE itens SET nome = :nome, assunto = :assunto, descricao = :descricao WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(['nome' => $nome, 'assunto' => $assunto, 'descricao' => $descricao, 'id' => $id])) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head><title>Editar Item</title></head>
<body>
    <h1>Editar Item #<?php echo $id; ?></h1>
    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo $item['nome']; ?>" required><br><br>
        
        <label>Assunto:</label><br>
        <input type="text" name="assunto" value="<?php echo $item['assunto']; ?>" required><br><br>
        
        <label>Descrição:</label><br>
        <textarea name="descricao" rows="4"><?php echo $item['descricao']; ?></textarea><br><br>
        
        <button type="submit">Atualizar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>
