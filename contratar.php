<?php
// ============================================
// contratar.php — Processa a contratação
// ============================================
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit();
}

// Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /freehus/home.php");
    exit();
}

include 'config/conexao.php';

// Pega o usuário da SESSÃO (não mais do POST)
$usuario  = $_SESSION['usuario_nome'] ?? 'Usuário';
$servico  = trim($_POST['servico']  ?? '');
$endereco = trim($_POST['endereco'] ?? '');

// Validação básica
if (empty($servico) || empty($endereco)) {
    header("Location: /freehus/home.php");
    exit();
}

// PREPARED STATEMENT — previne SQL Injection
$stmt = $conn->prepare("INSERT INTO contratacoes (usuario, servico, endereco) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $usuario, $servico, $endereco);

$pageTitulo = "Solicitação";
include 'includes/header.php';
?>

<div class="container">

    <?php if ($stmt->execute()): ?>
        <div class="alerta-sucesso">
            ✅ Solicitação enviada com sucesso!
        </div>
    <?php else: ?>
        <div class="alerta-erro">
            ❌ Erro ao enviar solicitação. Tente novamente.
        </div>
    <?php endif; ?>

    <div class="card">
        <p><strong>Usuário:</strong> <?= htmlspecialchars($usuario) ?></p>
        <p><strong>Serviço:</strong> <?= htmlspecialchars($servico) ?></p>
        <p><strong>Endereço:</strong> <?= htmlspecialchars($endereco) ?></p>
    </div>

    <a href="home.php" class="btn" style="text-align:center; display:block; margin-top:16px;">
        ← Voltar ao início
    </a>

</div>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>