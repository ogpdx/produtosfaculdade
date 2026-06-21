<?php
// Importar conexão com o banco de dados
require_once 'db.php';

// Inicializar variáveis de erro e dados do formulário
$errors = [];
$nome = '';
$descricao = '';
$preco = '';
$precoRaw = '';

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
    // Se o usuário digitou apenas com ponto ou vírgula decimal direta sem milhar (ex: 1250,50 ou 1250.50):
    if (strpos($precoRaw, ',') !== false && strpos($precoRaw, '.') === false) {
        $precoVal = str_replace(',', '.', $precoRaw);
    } elseif (strpos($precoRaw, ',') === false && strpos($precoRaw, '.') === false) {
        $precoVal = $precoRaw;
    } elseif (strpos($precoRaw, ',') !== false && strpos($precoRaw, '.') !== false) {
        // Formato com milhar e decimal: 1.250,00 -> 1250.00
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

    // Se não houver erros, fazer a inserção no banco de dados
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco) VALUES (:nome, :descricao, :preco)");
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => !empty($descricao) ? $descricao : null,
                ':preco' => $preco
            ]);

            // Redirecionar com mensagem de sucesso
            header('Location: index.php?msg=cadastrado');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Erro no banco de dados ao salvar o produto: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto - StockFlow</title>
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
                <li><a href="cadastro.php" class="nav-link active">Novo Produto</a></li>
            </ul>
        </div>
    </header>

    <!-- Área de Conteúdo Principal -->
    <main class="main-container">
        
        <div class="form-card">
            <div class="form-header">
                <h2>Cadastrar Novo Produto</h2>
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

            <form action="cadastro.php" method="POST">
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
                            <input type="text" id="preco" name="preco" class="form-control" placeholder="0,00" value="<?= htmlspecialchars($precoRaw !== '' ? $precoRaw : '', ENT_QUOTES, 'UTF-8') ?>" required>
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
                    <button type="submit" class="btn btn-primary">Salvar Produto</button>
                </div>
            </form>
        </div>

    </main>

    <!-- Rodapé -->
    <footer class="app-footer">
        <p>&copy; <?= date('Y') ?> <strong>StockFlow</strong> - Sistema de Gerenciamento de Produtos. Desenvolvido para Projeto Prático.</p>
    </footer>

    <!-- Script de ajuda de formatação básica do preço (opcional, melhora a experiência) -->
    <script>
        const priceInput = document.getElementById('preco');
        priceInput.addEventListener('blur', function() {
            let val = this.value.trim();
            if (val !== '') {
                // Tenta ajustar levemente se o usuário esquecer a vírgula/ponto das decimais
                // ou se digitar com vírgula no lugar errado. Mantemos simples para deixar o PHP processar
            }
        });
    </script>
</body>
</html>
