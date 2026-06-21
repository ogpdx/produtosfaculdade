<?php
// Configurações do Banco de Dados
$host = 'localhost';
$dbname = 'gerenciador_produtos';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

// Configuração do DSN (Data Source Name)
$dsn = "mysql:host=$host;charset=$charset";

try {
    // 1. Tentar conectar ao servidor MySQL
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    // 2. Criar o banco de dados se não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // 3. Conectar ao banco de dados específico
    $pdo->exec("USE `$dbname`");

    // 4. Criar a tabela se não existir
    $tableSql = "
    CREATE TABLE IF NOT EXISTS produtos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(150) NOT NULL,
        descricao TEXT,
        preco DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
        criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $pdo->exec($tableSql);

} catch (PDOException $e) {
    // Caso ocorra erro de conexão, exibir uma página de erro esteticamente agradável e explicativa
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erro de Conexão - Sistema de Produtos</title>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root {
                --bg-primary: #0f172a;
                --text-primary: #f8fafc;
                --text-secondary: #94a3b8;
                --card-bg: #1e293b;
                --accent-red: #ef4444;
                --border-color: #334155;
            }
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: var(--bg-primary);
                color: var(--text-primary);
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                margin: 0;
                padding: 20px;
                box-sizing: border-box;
            }
            .error-container {
                background-color: var(--card-bg);
                border: 1px solid var(--border-color);
                border-radius: 16px;
                padding: 40px;
                max-width: 600px;
                width: 100%;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
                text-align: center;
                animation: fadeIn 0.5s ease-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .icon {
                font-size: 64px;
                color: var(--accent-red);
                margin-bottom: 20px;
            }
            h1 {
                font-size: 24px;
                font-weight: 700;
                margin: 0 0 16px 0;
                letter-spacing: -0.5px;
            }
            p {
                color: var(--text-secondary);
                line-height: 1.6;
                margin-bottom: 24px;
            }
            .diagnostic-box {
                background-color: #0b0f19;
                border-radius: 8px;
                padding: 16px;
                text-align: left;
                font-family: monospace;
                font-size: 13px;
                color: #f43f5e;
                overflow-x: auto;
                border: 1px solid rgba(239, 68, 68, 0.2);
                margin-bottom: 24px;
            }
            .instructions {
                text-align: left;
                background: rgba(255, 255, 255, 0.03);
                padding: 20px;
                border-radius: 8px;
                border: 1px solid var(--border-color);
            }
            .instructions h2 {
                font-size: 16px;
                margin-top: 0;
                color: #e2e8f0;
            }
            .instructions ul {
                margin: 0;
                padding-left: 20px;
                color: var(--text-secondary);
                font-size: 14px;
            }
            .instructions li {
                margin-bottom: 8px;
            }
            .btn-retry {
                display: inline-block;
                background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
                color: white;
                text-decoration: none;
                padding: 12px 24px;
                border-radius: 8px;
                font-weight: 600;
                font-size: 14px;
                transition: all 0.2s;
                border: none;
                cursor: pointer;
                box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
                margin-top: 20px;
            }
            .btn-retry:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 15px rgba(99, 102, 241, 0.4);
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="icon">⚠️</div>
            <h1>Falha na Conexão com o Banco de Dados</h1>
            <p>Não foi possível estabelecer uma conexão com o servidor MySQL local. Por favor, verifique se o seu servidor de banco de dados (como XAMPP, WAMP ou Docker) está ativo.</p>
            
            <div class="diagnostic-box">
                <strong>Detalhe Técnico:</strong><br>
                <?= htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') ?>
            </div>

            <div class="instructions">
                <h2>Como resolver isso?</h2>
                <ul>
                    <li>Certifique-se de que o <strong>Apache</strong> e o <strong>MySQL</strong> estão em execução no seu painel do XAMPP/WAMP.</li>
                    <li>Verifique se as credenciais de acesso em <code>db.php</code> coincidem com a sua instalação local do banco de dados.</li>
                    <li>Por padrão, a senha do usuário <code>root</code> no XAMPP é vazia (<code>''</code>) e no WAMP pode ser vazia ou <code>root</code>.</li>
                </ul>
            </div>

            <button onclick="window.location.reload();" class="btn-retry">Tentar Novamente</button>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>
