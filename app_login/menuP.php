<?php
session_start(); // Inicia a sessão para acessar as variáveis

// Verifica se o usuário está logado
// Se 'user_id' não existir na sessão, redireciona para o login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Se chegou até aqui, o usuário está logado.
// Pega o nome do usuário da sessão para exibir.
$nome_usuario = $_SESSION['user_nome'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal</title>
    <!-- Incluindo Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Menu de Navegação do Bootstrap -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Meu Sistema</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <!-- Mostra o nome do usuário logado -->
                        <span class="navbar-text me-3">
                            Olá, <?php echo htmlspecialchars($nome_usuario); ?>!
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Conteúdo da Página -->
    <div class="container mt-5">
        <div class="p-5 mb-4 bg-light rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Bem-vindo ao Menu Principal</h1>
                <p class="col-md-8 fs-4">
                    Esta é a página principal do sistema. Você o
                    fez o login com sucesso.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
