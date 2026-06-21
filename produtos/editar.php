<?php
// Importar conexão com o banco de dados
require_once 'db.php';

// Validar se o ID foi fornecido via GET
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    // Buscar o produto para pré-preenchimento
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $produto = $stmt->fetch();

    // Se o produto não for encontrado, redireciona
    if (!$produto) {
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    die("Erro ao buscar produto: " . $e->getMessage());
}

// Inicializar variáveis de erro e dados do formulário com dados existentes do banco
$errors = [];
$nome = $produto['nome'];
$descricao = $produto['descricao'] ?? '';
$precoRaw = number_format($produto['preco'], 2, ',', ''); // Formatar para exibição amigável no input brasileiro

// Processar formulário quando enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitar e coletar dados
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $descricao = isset($_POST['descricao']) ? trim($_POST['descricao']) : '';
    $precoRaw = isset($_POST['preco']) ? trim($_POST['preco']) : '';

    // Validação do campo 'Nome'
    if (empty($nome)) {
        $errors[] = 'O nome do produto é obrigatório.';
    } elseif (mb_strlen($nome) > 150) {
        $errors[] = 'O nome do produto deve ter no máximo 150 caracteres.';
    }

    // Validação e formatação do campo 'Preço'
    // Converte vírgula para ponto caso o usuário digite no formato brasileiro (ex: 10,50)
    $precoVal = str_replace(['.', ','], ['', '.'], $precoRaw); // remove pontos de milhar, troca vírgula decimal
    if (strpos($precoRaw, ',') !== false && strpos($precoRaw, '.') === false) {
        $precoVal = str_replace(',', '.', $precoRaw);
    } elseif (strpos($precoRaw, ',') === false && strpos($precoRaw, '.') === false) {
        $precoVal = $precoRaw;
    } elseif (strpos($precoRaw, ',') !== false && strpos($precoRaw, '.') !== false) {
        $precoVal = str_replace('.', '', $precoRaw);
        $precoVal = str_replace(',', '.', $precoVal);
    }

    if (empty($precoRaw)) {
        $errors[] = 'O preço do produto é obrigatório.';
    } elseif (!is_numeric($precoVal) || floatval($precoVal) < 0) {
        $errors[] = 'O preço informado deve ser um valor numérico válido e maior ou igual a zero.';
    } else {
        $preco = floatval($precoVal);
    }

    // Se não houver erros, fazer a atualização no banco de dados
    if (empty($errors)) {
        try {
            $stmtUpdate = $pdo->prepare("UPDATE produtos SET nome = :nome, descricao = :descricao, preco = :preco WHERE id = :id");
            $stmtUpdate->execute([
                ':nome' => $nome,
                ':descricao' => !empty($descricao) ? $descricao : null,
                ':preco' => $preco,
                ':id' => $id
            ]);

            // Redirecionar com mensagem de sucesso
            header('Location: index.php?msg=atualizado');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Erro no banco de dados ao atualizar o produto: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - StockFlow</title>
    <!-- CSS Customizado -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Cabeçalho Principal -->
    <header class="app-header">
        <div class="navbar">
            <a href="index.php" class="brand">
                <div class="brand-icon">📦</div>
                <div class="brand-name">StockFlow</div>
                <span class="brand-tag">v1.0</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="nav-link">Produtos</a></li>
                <li><a href="cadastro.php" class="nav-link">Novo Produto</a></li>
            </ul>
        </div>
    </header>

    <!-- Área de Conteúdo Principal -->
    <main class="main-container">
        
        <div class="form-card">
            <div class="form-header">
                <h2>Editar Produto #<?= $id ?></h2>
                <a href="index.php" style="color: var(--text-muted); text-decoration: none; font-size: 20px;" title="Voltar à Listagem">&times;</a>
            </div>

            <!-- Exibir Erros de Validação se existirem -->
            <?php if (!empty($errors)): ?>
                <div style="padding: 20px 32px 0 32px;">
                    <div class="alert alert-danger" id="validation-alert">
                        <span>⚠️</span>
                        <div style="flex: 1;">
                            <strong style="display: block; margin-bottom: 4px;">Por favor, corrija os erros abaixo:</strong>
                            <ul style="margin: 0; padding-left: 20px;">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <form action="editar.php?id=<?= $id ?>" method="POST">
                <div class="form-body">
                    <!-- Nome do Produto -->
                    <div class="form-group">
                        <label for="nome" class="form-label">Nome do Produto <span class="required">*</span></label>
                        <input type="text" id="nome" name="nome" class="form-control" placeholder="Ex: Monitor Gamer UltraWide 29''" value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>" required maxlength="150" autofocus>
                    </div>

                    <!-- Preço do Produto -->
                    <div class="form-group">
                        <label for="preco" class="form-label">Preço de Venda <span class="required">*</span></label>
                        <div class="price-input-wrapper">
                            <span class="price-currency">R$</span>
                            <input type="text" id="preco" name="preco" class="form-control" placeholder="0,00" value="<?= htmlspecialchars($precoRaw, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <small style="color: var(--text-muted); display: block; margin-top: 6px; font-size: 12px;">Use o formato decimal padrão (ex: 1250,99 ou 1250.99).</small>
                    </div>

                    <!-- Descrição do Produto -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="descricao" class="form-label">Descrição do Produto</label>
                        <textarea id="descricao" name="descricao" class="form-control" placeholder="Descreva os principais recursos, especificações técnicas e condições do produto..."><?= htmlspecialchars($descricao, ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>

    </main>

    <!-- Rodapé -->
    <footer class="app-footer">
        <p>&copy; <?= date('Y') ?> <strong>StockFlow</strong> - Sistema de Gerenciamento de Produtos. Desenvolvido para Projeto Prático.</p>
    </footer>
</body>
</html>
