<?php
// ============================================
// auth/cadastro_process.php — Processa cadastro
// ============================================
session_start();
include '../config/conexao.php';

// Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /freehus/cadastro.php");
    exit;
}

// Pega e limpa os campos
$nome     = trim($_POST['nome']     ?? '');
$email    = trim($_POST['email']    ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$senha    = trim($_POST['senha']    ?? '');

// Validação: campos obrigatórios
if (empty($nome) || empty($email) || empty($senha)) {
    header("Location: /freehus/cadastro.php?erro=campos_vazios");
    exit;
}

// Validação: senha mínima de 6 caracteres
if (strlen($senha) < 6) {
    header("Location: /freehus/cadastro.php?erro=senha_curta");
    exit;
}

// Verifica se o e-mail já existe no banco
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: /freehus/cadastro.php?erro=email_existe");
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Criptografa a senha com bcrypt (seguro e irreversível)
// NUNCA salvar senha em texto puro no banco!
$senhaCriptografada = password_hash($senha, PASSWORD_BCRYPT);

// Insere o novo usuário com prepared statement
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, telefone, senha) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nome, $email, $telefone, $senhaCriptografada);

if ($stmt->execute()) {
    // Cadastro bem-sucedido — redireciona pro login com mensagem
    header("Location: /freehus/index.php?sucesso=cadastro");
    exit;
} else {
    // Erro no banco
    header("Location: /freehus/cadastro.php?erro=campos_vazios");
    exit;
}

$stmt->close();
$conn->close();
?>
