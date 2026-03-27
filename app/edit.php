<?php 
// Ajuste do caminho para o banco que está na pasta repository
include '../repository/db.php'; 
include 'header.php'; 

// Busca os dados atuais do item para preencher o formulário
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM itens WHERE id = :id");
$stmt->execute(['id' => $id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

// Processa a atualização quando o botão for clicado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $assunto = $_POST['assunto'];
    $descricao = $_POST['descricao'];

    $sql = "UPDATE itens SET nome = :nome, assunto = :assunto, descricao = :descricao WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(['nome' => $nome, 'assunto' => $assunto, 'descricao' => $descricao, 'id' => $id])) {
        // Redireciona para a listagem com mensagem de sucesso
        echo "<script>window.location.href='list.php?editado=1';</script>";
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Editar Solicitação #<?php echo $id; ?></h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nome do Solicitante</label>
                        <input type="text" name="nome" class="form-control" value="<?php echo $item['nome']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Assunto</label>
                        <input type="text" name="assunto" class="form-control" value="<?php echo $item['assunto']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descrição do Problema</label>
                        <textarea name="descricao" class="form-control" rows="4"><?php echo $item['descricao']; ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                        <a href="list.php" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
