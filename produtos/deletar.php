<?php
// Importar conexão com o banco de dados
require_once 'db.php';

// Obter e validar o ID do produto a ser excluído
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    try {
        // Preparar a consulta de exclusão
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
        $stmt->execute([':id' => $id]);

        // Verificar se algum registro foi realmente afetado/excluído
        if ($stmt->rowCount() > 0) {
            header('Location: index.php?msg=deletado');
            exit;
        } else {
            header('Location: index.php?msg=erro_deletar');
            exit;
        }
    } catch (PDOException $e) {
        // Redireciona com mensagem genérica de erro no banco de dados
        header('Location: index.php?msg=erro_conexao');
        exit;
    }
} else {
    // ID inválido
    header('Location: index.php?msg=erro_deletar');
    exit;
}
?>
