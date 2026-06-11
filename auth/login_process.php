<?php
// ============================================
// auth/login_process.php — Processa o login
// ============================================
session_start();
include '../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /freehus/index.php");
    exit;
}

$contato = trim($_POST['contato'] ?? '');
$senha   = trim($_POST['senha']   ?? '');

// Validação básica
if (empty($contato) || empty($senha)) {
    header("Location: /freehus/index.php?erro=campo_vazio");
    exit;
}

// Busca o usuário pelo e-mail ou telefone
$stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ? OR telefone = ? LIMIT 1");
$stmt->bind_param("ss", $contato, $contato);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    // Verifica a senha usando password_verify (compatível com password_hash)
    if (password_verify($senha, $usuario['senha'])) {
        // Senha correta — cria a sessão
        $_SESSION['usuario_id']   = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario']      = $contato;

        header("Location: /freehus/home.php");
        exit;
    } else {
        // Senha incorreta
        header("Location: /freehus/index.php?erro=senha_incorreta");
        exit;
    }
} else {
    // Usuário não encontrado
    header("Location: /freehus/index.php?erro=nao_encontrado");
    exit;
}

$stmt->close();
$conn->close();
?>
