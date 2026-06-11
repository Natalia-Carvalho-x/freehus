<?php
// ============================================
// auth/perfil_process.php — Atualiza perfil
// ============================================
session_start();
include '../config/conexao.php';

if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /freehus/perfil.php");
    exit;
}

$id   = $_SESSION['usuario_id'];
$acao = $_POST['acao'] ?? '';

// ---- Atualizar dados pessoais ----
if ($acao === 'dados') {
    $nome     = trim($_POST['nome']     ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($nome)) {
        header("Location: /freehus/perfil.php?erro=campos_vazios");
        exit;
    }

    $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, telefone = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nome, $telefone, $id);
    $stmt->execute();
    $stmt->close();

    // Atualiza o nome na sessão
    $_SESSION['usuario_nome'] = $nome;

    header("Location: /freehus/perfil.php?sucesso=1");
    exit;
}

// ---- Alterar senha ----
if ($acao === 'senha') {
    $senhaAtual = trim($_POST['senha_atual'] ?? '');
    $senhaNova  = trim($_POST['senha_nova']  ?? '');

    if (empty($senhaAtual) || empty($senhaNova)) {
        header("Location: /freehus/perfil.php?erro=campos_vazios");
        exit;
    }

    if (strlen($senhaNova) < 6) {
        header("Location: /freehus/perfil.php?erro=senha_curta");
        exit;
    }

    // Verifica a senha atual
    $stmt = $conn->prepare("SELECT senha FROM usuarios WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!password_verify($senhaAtual, $row['senha'])) {
        header("Location: /freehus/perfil.php?erro=senha_incorreta");
        exit;
    }

    // Salva a nova senha criptografada
    $novaCriptografada = password_hash($senhaNova, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
    $stmt->bind_param("si", $novaCriptografada, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: /freehus/perfil.php?sucesso=1");
    exit;
}

header("Location: /freehus/perfil.php");
$conn->close();
?>
