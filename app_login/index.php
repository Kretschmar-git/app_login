<?php
session_start(); // Sempre inicie a sessão no topo
require 'conexao.php';

// Se o usuário já estiver logado, redireciona para o menu
if (isset($_SESSION['user_id'])) {
    header("Location: menu(.php");
    exit;
}

$erro = '';

// Verifica se o formulário de login foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'] ?? null;
    $senha = $_POST['senha'] ?? null;

    if (empty($login) || empty($senha)) {
        $erro = "Login e senha são obrigatórios.";
    } else {
        // Busca o usuário no banco de dados pelo login
        $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuario WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();         // armazena o resultado da busca em um array $user

        // Verifica se o usuário existe E se a senha está correta em relação a senha do banco de dados
        if ($user && password_verify($senha, $user['senha'])) {
            // Login bem-sucedido!
            
            // Armazena os dados do usuário na sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            
            // Redireciona para o menu principal
            // Esta é a função header() que você pediu para pesquisar!
            header("Location: menuP.php");
            exit; // É importante chamar exit() após o header() para parar a execução.
        
        } else {
            // Usuário ou senha inválidos
            $erro = "Login ou senha inválidos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema</title>
    <!-- Incluindo Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-container {
            max-width: 400px;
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
            <h2 class="text-center mb-4">Acessar Sistema</h2>
            
            <?php if ($erro): ?>
                <div class="alert alert-danger"><?php echo $erro; ?></div>
            <?php endif; ?>

            <form action="index.php" method="POST">
                <div class="mb-3">
                    <label for="login" class="form-label">Login</label>
                    <input type="text" class="form-control" id="login" name="login" required>
                </div>
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Entrar</button>
                </div>
            </form>
            <div class="text-center mt-3">
                <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a></p>
            </div>
        </div>
    </div>
</body>
</html>
