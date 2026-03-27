<?php 
include '../repository/db.php'; 

// --- ADICIONE ESTE BLOCO LOGO ABAIXO DO INCLUDE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $assunto = $_POST['assunto'];
    $descricao = $_POST['descricao'];

    // Prepara o SQL para inserir no banco
    $sql = "INSERT INTO itens (nome, assunto, descricao) VALUES (:nome, :assunto, :descricao)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(['nome' => $nome, 'assunto' => $assunto, 'descricao' => $descricao])) {
        // Redireciona para a lista após salvar
        header("Location: list.php?sucesso=1");
        exit;
    }
}
// --------------------------------------------------

include 'header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Cadastrar Nova Solicitação</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="create.php">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nome Completo</label>
                        <input type="text" name="nome" class="form-control" placeholder="Ex: João Silva" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Assunto</label>
                        <input type="text" name="assunto" class="form-control" placeholder="Ex: Suporte Técnico" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="4" placeholder="Detalhes da solicitação..."></textarea>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success shadow-sm">Salvar Solicitação</button>
                        <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
