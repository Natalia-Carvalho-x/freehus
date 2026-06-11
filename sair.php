<?php
// ============================================
// sair.php — Encerra a sessão do usuário
// ============================================
session_start();

// Destroi todos os dados da sessão
session_destroy();

// Redireciona para o login
header("Location: /freehus/index.php");
exit();
?>