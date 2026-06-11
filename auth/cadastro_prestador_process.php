<?php
// ============================================
// auth/cadastro_prestador_process.php
// ============================================
session_start();
include '../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /freehus/cadastro_prestador.php");
    exit;
}

$nome      = trim($_POST['nome']      ?? '');
$email     = trim($_POST['email']     ?? '');
$telefone  = trim($_POST['telefone']  ?? '');
$servico   = trim($_POST['servico']   ?? '');
$endereco  = trim($_POST['endereco']  ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$senha     = trim($_POST['senha']     ?? '');

// Validação: campos obrigatórios
if (empty($nome) || empty($email) || empty($servico) || empty($senha)) {
    header("Location: /freehus/cadastro_prestador.php?erro=campos_vazios");
    exit;
}

// Validação: senha mínima
if (strlen($senha) < 6) {
    header("Location: /freehus/cadastro_prestador.php?erro=senha_curta");
    exit;
}

// Verifica se e-mail já existe
$stmt = $conn->prepare("SELECT id FROM prestadores WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: /freehus/cadastro_prestador.php?erro=email_existe");
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Criptografa a senha
$senhaCriptografada = password_hash($senha, PASSWORD_BCRYPT);

// Insere o prestador
$stmt = $conn->prepare("INSERT INTO prestadores (nome, email, telefone, servico, descricao, endereco, senha) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $nome, $email, $telefone, $servico, $descricao, $endereco, $senhaCriptografada);

if ($stmt->execute()) {
    header("Location: /freehus/login_prestador.php?sucesso=cadastro");
    exit;
} else {
    header("Location: /freehus/cadastro_prestador.php?erro=campos_vazios");
    exit;
}

$stmt->close();
$conn->close();
?>
