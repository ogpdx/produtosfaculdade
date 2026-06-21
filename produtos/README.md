# Sistema de Gerenciamento de Produtos - StockFlow

Este é um sistema web simples, seguro e responsivo desenvolvido com **PHP (puro)**, **HTML5**, **CSS3 (Customizado)** e **MySQL**, com o objetivo de demonstrar a implementação de operações completas de CRUD (Create, Read, Update, Delete) integradas com banco de dados.

O projeto foi projetado com uma interface de usuário moderna e fluida, utilizando boas práticas de desenvolvimento de software e segurança básica.

---

## 🚀 Recursos Principais

1. **Dashboard & Estatísticas**: Mostra de forma instantânea o total de produtos cadastrados, preço médio de mercado e o preço do item mais caro.
2. **Listagem Dinâmica (Read)**: Exibe os produtos com visualização limpa, formatação de moedas no padrão brasileiro (`R$ X.XXX,XX`) e marcações automáticas de itens de alto valor ("Premium").
3. **Mecanismo de Busca**: Barra de pesquisa integrada que filtra produtos em tempo real por nome ou descrição.
4. **Cadastro Fácil (Create)**: Formulário elegante de inserção com validação de preenchimento e suporte automático a preços digitados com vírgula ou ponto decimal.
5. **Edição Segura (Update)**: Permite editar os campos do produto através de formulário pré-preenchido seguro, recarregando os dados diretamente do banco de dados.
6. **Exclusão Rápida (Delete)**: Botão de exclusão com sistema de confirmação em JavaScript para evitar exclusões acidentais.

---

## 🔒 Segurança Implementada

- **Prevenção contra SQL Injection**: Uso de consultas preparadas (**Prepared Statements**) através da biblioteca **PDO** em todas as operações de leitura e gravação no banco de dados.
- **Prevenção contra Cross-Site Scripting (XSS)**: Higienização e escape de saída de todos os dados inseridos por usuários na tela com a função `htmlspecialchars()`.
- **Validação de Dados Rigorosa**: Validação no lado do cliente (HTML5) e dupla validação de tipos de dados no lado do servidor em PHP antes de efetuar qualquer gravação no banco.

---

## 📂 Estrutura de Pastas do Projeto

```text
├── css/
│   └── style.css            # Estilização e design responsivo (Vanilla CSS)
├── db.php                   # Conexão PDO com auto-criação do banco de dados e tabela
├── schema.sql               # Script de criação manual da base de dados e da tabela produtos
├── index.php                # Painel/Dashboard de listagem de produtos com barra de busca
├── cadastro.php             # Formulário e lógica de cadastro (Insert)
├── editar.php               # Formulário e lógica de edição (Update)
├── deletar.php              # Processador lógico de remoção de produtos (Delete)
└── README.md                # Instruções e documentação do sistema (Este arquivo)
```

---

## 🛠️ Instruções de Configuração e Execução

### Pré-requisitos
- Um servidor web local com suporte a **PHP 7.4+** e banco de dados **MySQL/MariaDB** (Exemplo: **XAMPP**, **WAMP**, **Laragon** ou **MAMP**).

### Instalação Passo a Passo

1. **Copiar os Arquivos**:
   - Extraia o conteúdo deste projeto (ou clone a pasta) dentro da pasta pública do seu servidor local:
     - No **XAMPP**: `C:\xampp\htdocs\projeto_produtos\`
     - No **WAMP**: `C:\wamp64\www\projeto_produtos\`

2. **Iniciar o Servidor Local**:
   - Abra o painel do seu software (ex: XAMPP Control Panel) e inicie os módulos **Apache** e **MySQL**.

3. **Criação do Banco de Dados**:
    - **Método Automático (Recomendado)**: O sistema está programado para verificar a conexão e **criar automaticamente o banco de dados `gerenciador_produtos` e a tabela `produtos`** na primeira execução de forma limpa e vazia! Basta acessar a aplicação.
   - **Método Manual**: Se preferir rodar manualmente, abra o **phpMyAdmin** (`http://localhost/phpmyadmin`), vá em "Importar", selecione o arquivo `schema.sql` contido no diretório do projeto e execute.

4. **Ajuste de Credenciais (Se necessário)**:
   - Se o seu servidor MySQL usar usuário ou senha diferentes do padrão (usuário `root` sem senha), abra o arquivo `db.php` e altere os campos abaixo:
     ```php
     $username = 'seu_usuario';
     $password = 'sua_senha';
     ```

5. **Acessar a Aplicação**:
   - Abra o seu navegador de internet e acesse:
     `http://localhost/projeto_produtos/` (ou a pasta correspondente configurada).

---

## 👨‍💻 Autor
Desenvolvido como entrega oficial da Questão 1 de Projeto Prático.
