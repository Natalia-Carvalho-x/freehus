<?php
// ============================================
// sair_prestador.php — Encerra sessão prestador
// ============================================
session_start();
session_destroy();
header("Location: /freehus/login_prestador.php");
exit;
?>
