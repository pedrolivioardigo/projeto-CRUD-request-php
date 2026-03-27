<?php
include '../repository/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM itens WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

// Redireciona de volta para a listagem
header("Location: list.php?excluido=1");
exit;
?>
