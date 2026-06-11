<?php
// ============================================
// login_prestador.php — Login do Prestador
// ============================================
session_start();

if (isset($_SESSION['prestador_id'])) {
    header("Location: /freehus/painel_prestador.php");
    exit;
}

$erro    = $_GET['erro']    ?? null;
$sucesso = $_GET['sucesso'] ?? null;

$esconderNavbar = true;
$pageTitulo = "Login — Prestador";
include 'includes/header.php';
?>

<div class="login-topo">
    <span class="login-logo">FreeHus</span>
    <span class="login-topo-sub">Área do Prestador</span>
</div>

<main class="login-wrapper">
    <div class="login-card">

        <h1>Entrar como<br>Prestador</h1>

        <?php if ($erro === 'nao_encontrado'): ?>
            <div class="alerta-erro">❌ E-mail não encontrado.</div>
        <?php elseif ($erro === 'senha_incorreta'): ?>
            <div class="alerta-erro">❌ Senha incorreta.</div>
        <?php elseif ($erro === 'campo_vazio'): ?>
            <div class="alerta-erro">❌ Preencha todos os campos.</div>
        <?php elseif ($sucesso === 'cadastro'): ?>
            <div class="alerta-sucesso">✅ Cadastro realizado! Faça login.</div>
        <?php endif; ?>

        <form action="auth/login_prestador_process.php" method="POST">

            <input type="email" name="email" placeholder="Seu e-mail" required>

            <div class="campo-senha">
                <input type="password" name="senha" id="inputSenha"
                       placeholder="Sua senha" required>
                <button type="button" class="btn-olho" onclick="toggleSenha()">👁️</button>
            </div>

            <button type="submit" class="btn">Entrar</button>

        </form>

        <div class="separador">ou</div>

        <a href="/freehus/cadastro_prestador.php" class="link-login">
            Não tenho cadastro → Criar conta de prestador
        </a>

        <a href="/freehus/index.php" class="link-login" style="color: var(--texto-suave); margin-top:8px;">
            Sou cliente → Entrar como cliente
        </a>

    </div>
</main>

<script>
function toggleSenha() {
    const input = document.getElementById('inputSenha');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

<?php include 'includes/footer.php'; ?>
