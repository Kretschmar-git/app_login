<?php
require 'conexao.php';
session_start(); // Inicia a sessão

$erro = '';
$sucesso = '';

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? null;             // o mesmo que isset($_POST['nome']) ? $_POST['nome'] : null;
    $login = $_POST['login'] ?? null;           // o mesmo que isset($_POST['login']) ? $_POST['login'] : null;
    $senha = $_POST['senha'] ?? null;           // o mesmo que isset($_POST['senha']) ? $_POST['senha'] : null;


    // Validação simples
    if (empty($nome) || empty($login) || empty($senha)) {
        $erro = "Todos os campos são obrigatórios.";
    } else {
        // Verifica se o login já existe
        $stmt = $pdo->prepare("SELECT id FROM usuario WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $erro = "Este login já está em uso. Por favor, escolha outro.";
        } else {
            // Se não existe, cria o novo usuário
            
            // IMPORTANTE: Gerar o hash da senha
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            
            // Insere no banco de dados
            $stmt = $pdo->prepare("INSERT INTO usuario (nome, login, senha) VALUES (?, ?, ?)");
            try {
                $stmt->execute([$nome, $login, $senhaHash]);
                $sucesso = "Usuário cadastrado com sucesso! Você já pode fazer o <a href='index.php'>login</a>.";
            } catch (PDOException $e) {
                $erro = "Erro ao cadastrar: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema de Login</title>
    <!-- Incluindo Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-container {
            max-width: 450px;
            margin: 5rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4">Criar Nova Conta</h2>
            
            <!-- Exibe mensagens de erro ou sucesso -->
            <?php if ($erro): ?>     <!-- se $erro estiver definido, exibe a mensagem de erro -->
                <div class="alert alert-danger"><?php echo $erro; ?></div>
            <?php endif; ?>

            <?php if ($sucesso): ?>     <!-- se $sucesso estiver definido, exibe a mensagem de sucesso -->
                <div class="alert alert-success"><?php echo $sucesso; ?></div>
            <?php endif; ?>

            <!-- Esconde o formulário se o cadastro foi bem-sucedido -->
            <?php if (!$sucesso): ?>    <!-- se $sucesso não estiver definido, exibe o formulário de cadastro -->
            <form action="cadastro.php" method="POST">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome Completo</label>
                    <input type="text" class="form-control" id="nome" name="nome" required>
                </div>
                <div class="mb-3">
                    <label for="login" class="form-label">Login (Usuário)</label>
                    <input type="text" class="form-control" id="login" name="login" required>
                </div>
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Cadastrar</button>
                </div>
            </form>
            <?php endif; ?>
            
            <div class="text-center mt-3">
                <p>Já tem uma conta? <a href="index.php">Faça o login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
