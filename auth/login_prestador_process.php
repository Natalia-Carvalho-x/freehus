<?php
// ============================================
// auth/login_prestador_process.php
// ============================================
session_start();
include '../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /freehus/login_prestador.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if (empty($email) || empty($senha)) {
    header("Location: /freehus/login_prestador.php?erro=campo_vazio");
    exit;
}

$stmt = $conn->prepare("SELECT id, nome, servico, senha FROM prestadores WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $prestador = $resultado->fetch_assoc();

    if (password_verify($senha, $prestador['senha'])) {
        // Sessão separada para prestador (não conflita com cliente)
        $_SESSION['prestador_id']      = $prestador['id'];
        $_SESSION['prestador_nome']    = $prestador['nome'];
        $_SESSION['prestador_servico'] = $prestador['servico'];

        header("Location: /freehus/painel_prestador.php");
        exit;
    } else {
        header("Location: /freehus/login_prestador.php?erro=senha_incorreta");
        exit;
    }
} else {
    header("Location: /freehus/login_prestador.php?erro=nao_encontrado");
    exit;
}

$stmt->close();
$conn->close();
?>
