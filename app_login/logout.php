<?php
session_start(); // Inicia a sessão

// Remove todas as variáveis da sessão
$_SESSION = array();

// Destrói a sessão
session_destroy();

// Redireciona o usuário de volta para a página de login
header("Location: index.php");
exit;
?>
