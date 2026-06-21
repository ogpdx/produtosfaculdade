<?php
// Importar conexão com o banco de dados (também cria DB/Tabela se necessário)
require_once 'db.php';

// Capturar termo de busca, se houver
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    // 1. Carregar Estatísticas Gerais (Total, Preço Médio, Maior Preço)
    $stmtTotal = $pdo->query("SELECT COUNT(*) FROM produtos");
    $totalProdutos = $stmtTotal->fetchColumn();

    $stmtAvg = $pdo->query("SELECT AVG(preco) FROM produtos");
    $precoMedio = $stmtAvg->fetchColumn() ?: 0.00;

    $stmtMax = $pdo->query("SELECT MAX(preco) FROM produtos");
    $maiorPreco = $stmtMax->fetchColumn() ?: 0.00;

    // 2. Carregar Lista de Produtos (com ou sem filtro de busca)
    if ($search !== '') {
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE nome LIKE :search OR descricao LIKE :search ORDER BY id DESC");
        $stmt->execute(['search' => "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
    }
    $produtos = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Erro ao carregar dados: " . $e->getMessage());
}

// Capturar mensagens de feedback do sistema
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$alertType = 'success';
$alertMessage = '';

if ($msg === 'cadastrado') {
    $alertMessage = 'Produto cadastrado com sucesso!';
} elseif ($msg === 'atualizado') {
    $alertMessage = 'Produto atualizado com sucesso!';
} elseif ($msg === 'deletado') {
    $alertMessage = 'Produto removido com sucesso!';
} elseif ($msg === 'erro_deletar') {
    $alertType = 'danger';
    $alertMessage = 'Erro ao tentar excluir o produto. ID inválido.';
} elseif ($msg === 'erro_conexao') {
    $alertType = 'danger';
    $alertMessage = 'Erro na operação do banco de dados.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Produtos</title>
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
                <li><a href="index.php" class="nav-link active">Produtos</a></li>
                <li><a href="cadastro.php" class="nav-link">Novo Produto</a></li>
            </ul>
        </div>
    </header>

    <!-- Área de Conteúdo Principal -->
    <main class="main-container">

        <!-- Exibição de Alertas -->
        <?php if ($alertMessage): ?>
            <div class="alert alert-<?= $alertType ?>" id="system-alert">
                <span><?= $alertType === 'success' ? '✨' : '⚠️' ?></span>
                <p style="margin: 0; flex: 1;"><?= htmlspecialchars($alertMessage, ENT_QUOTES, 'UTF-8') ?></p>
                <button onclick="document.getElementById('system-alert').style.display='none';"
                    style="background: none; border: none; font-size: 16px; cursor: pointer; color: inherit; font-weight: bold; opacity: 0.6;">&times;</button>
            </div>
        <?php endif; ?>

        <!-- Cartões de Estatísticas Rápidas -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">📦</div>
                <div class="stat-info">
                    <span class="stat-label">Total de Produtos</span>
                    <span class="stat-value"><?= $totalProdutos ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">💰</div>
                <div class="stat-info">
                    <span class="stat-label">Preço Médio</span>
                    <span class="stat-value">R$ <?= number_format($precoMedio, 2, ',', '.') ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow">🔥</div>
                <div class="stat-info">
                    <span class="stat-label">Maior Preço</span>
                    <span class="stat-value">R$ <?= number_format($maiorPreco, 2, ',', '.') ?></span>
                </div>
            </div>
        </section>

        <!-- Barra de Ações (Filtro de busca e Novo Produto) -->
        <section class="actions-bar">
            <form method="GET" action="index.php" class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" name="search" class="search-input" placeholder="Buscar por nome ou descrição..."
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($search !== ''): ?>
                    <a href="index.php"
                        style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); text-decoration: none; color: var(--text-muted); font-size: 12px; font-weight: 600;">Limpar</a>
                <?php endif; ?>
            </form>
            <a href="cadastro.php" class="btn btn-primary">
                <span>➕</span> Cadastrar Novo Produto
            </a>
        </section>

        <!-- Tabela de Produtos -->
        <section class="table-card">
            <?php if (count($produtos) > 0): ?>
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>Produto</th>
                                <th style="width: 180px;">Preço</th>
                                <th style="width: 180px;">Cadastro</th>
                                <th style="width: 200px; text-align: right;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produtos as $produto): ?>
                                <tr>
                                    <td>
                                        <span style="font-weight: 600; color: var(--text-muted);">#<?= $produto['id'] ?></span>
                                    </td>
                                    <td>
                                        <div class="product-cell">
                                            <a href="editar.php?id=<?= $produto['id'] ?>" class="product-title">
                                                <?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                            <div class="product-desc-truncated"
                                                title="<?= htmlspecialchars($produto['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($produto['descricao'] ?? 'Sem descrição.', ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price-badge">
                                            R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                        </span>
                                        <?php if ($produto['preco'] >= 1000): ?>
                                            <span class="premium-tag" title="Produto de Alto Valor">Premium</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span style="font-size: 13px; color: var(--text-muted);">
                                            <?= date('d/m/Y H:i', strtotime($produto['criado_em'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="editar.php?id=<?= $produto['id'] ?>" class="btn btn-secondary btn-sm">
                                                ✏️ Editar
                                            </a>
                                            <!-- Botão de Exclusão com Confirmação Segura em JS -->
                                            <a href="deletar.php?id=<?= $produto['id'] ?>" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Tem certeza que deseja excluir o produto \u0022<?= htmlspecialchars(addslashes($produto['nome']), ENT_QUOTES, 'UTF-8') ?>\u0022?');">
                                                🗑️ Excluir
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- Estado Vazio (Nenhum produto cadastrado ou encontrado na busca) -->
                <div class="empty-state">
                    <div class="empty-icon">📂</div>
                    <h3>Nenhum produto encontrado</h3>
                    <p>
                        <?php if ($search !== ''): ?>
                            Nenhum resultado corresponde à busca
                            "<strong><?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?></strong>". Tente outro termo.
                        <?php else: ?>
                            Você ainda não cadastrou nenhum produto no sistema.
                        <?php endif; ?>
                    </p>
                    <?php if ($search !== ''): ?>
                        <a href="index.php" class="btn btn-secondary">Ver Todos os Produtos</a>
                    <?php else: ?>
                        <a href="cadastro.php" class="btn btn-primary">Cadastrar Primeiro Produto</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

    </main>

    <!-- Rodapé -->
    <footer class="app-footer">
        <p>&copy; <?= date('Y') ?> <strong>StockFlow</strong> - Sistema de Gerenciamento de Produtos de forma
            Inteligente .</p>
    </footer>

    <!-- Auto fechar alerta após 5 segundos -->
    <script>
        const alert = document.getElementById('system-alert');
        if (alert) {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => alert.style.display = 'none', 500);
            }, 5000);
        }
    </script>
</body>

</html>