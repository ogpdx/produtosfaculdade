-- Criar o banco de dados caso não exista
CREATE DATABASE IF NOT EXISTS gerenciador_produtos DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gerenciador_produtos;

-- Criar a tabela de produtos
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL COMMENT 'Nome do produto',
    descricao TEXT COMMENT 'Descrição detalhada do produto',
    preco DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT 'Preço de venda do produto',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data e hora de cadastro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Opcional: Inserir alguns dados de teste para demonstração inicial
INSERT INTO produtos (nome, descricao, preco) VALUES
('Smartphone X Pro', 'Smartphone de última geração com 256GB de armazenamento, tela OLED e câmera tripla.', 4599.90),
('Notebook Ultra Slim', 'Notebook leve e rápido, ideal para trabalho, com processador Intel i7, 16GB de RAM e 512GB SSD.', 5800.00),
('Fone de Ouvido Noise Cancelling', 'Fone de ouvido sem fio bluetooth com cancelamento de ruído ativo e bateria de 30 horas.', 899.00),
('Teclado Mecânico RGB', 'Teclado mecânico compacto para jogos com switches silenciosos e iluminação RGB personalizável.', 349.90);
