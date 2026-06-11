<?php
// ============================================
// index.php — Tela de Login do FreeHus
// ============================================
$esconderNavbar = true;
$pageTitulo = "Entrar";

session_start();

// Se já está logado, vai pra home
if (isset($_SESSION['usuario'])) {
    header("Location: /freehus/home.php");
    exit;
}

// Mensagens de feedback
$erro    = $_GET['erro']    ?? null;
$sucesso = $_GET['sucesso'] ?? null;

include 'includes/header.php';
?>

<div class="login-topo">
    <span class="login-logo">FreeHus</span>
</div>

<main class="login-wrapper">
    <div class="login-card">

        <h1>Qual o seu endereço<br>E-mail ou Telefone?</h1>

        <!-- Mensagens de feedback -->
        <?php if ($erro === 'nao_encontrado'): ?>
            <div class="alerta-erro">❌ Usuário não encontrado. Verifique seus dados.</div>
        <?php elseif ($erro === 'senha_incorreta'): ?>
            <div class="alerta-erro">❌ Senha incorreta. Tente novamente.</div>
        <?php elseif ($erro === 'campo_vazio'): ?>
            <div class="alerta-erro">❌ Preencha o campo para continuar.</div>
        <?php elseif ($sucesso === 'cadastro'): ?>
            <div class="alerta-sucesso">✅ Conta criada com sucesso! Faça login.</div>
        <?php endif; ?>

        <!-- Formulário de login -->
        <form action="auth/login_process.php" method="POST">

            <input
                type="text"
                name="contato"
                placeholder="Telefone ou E-mail"
                autocomplete="email"
                required
            >

            <!-- Campo de senha com botão mostrar/ocultar -->
            <div class="campo-senha">
                <input
                    type="password"
                    name="senha"
                    id="inputSenha"
                    placeholder="Senha"
                    autocomplete="current-password"
                    required
                >
                <button type="button" class="btn-olho" onclick="toggleSenha()">👁️</button>
            </div>

            <button type="submit" class="btn">Continue</button>
        </form>

        <!-- Link para cadastro -->
        <a href="/freehus/cadastro.php" class="link-login">
            Não tem conta? → Criar conta grátis
        </a>

        <div class="separador">or</div>

        <!-- Botões de login social -->
        <button class="btn-social">
            <svg width="18" height="18" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.14 0 5.95 1.08 8.17 2.85l6.08-6.08C34.46 3.09 29.5 1 24 1 14.82 1 7.07 6.48 3.64 14.18l7.08 5.5C12.43 13.38 17.77 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.1 24.5c0-1.64-.15-3.22-.42-4.74H24v8.98h12.43c-.54 2.9-2.18 5.36-4.64 7.01l7.19 5.58C43.18 37.3 46.1 31.37 46.1 24.5z"/>
                <path fill="#FBBC05" d="M10.72 28.32A14.6 14.6 0 0 1 9.5 24c0-1.5.26-2.95.72-4.32l-7.08-5.5A23.94 23.94 0 0 0 0 24c0 3.87.93 7.52 2.56 10.74l8.16-6.42z"/>
                <path fill="#34A853" d="M24 47c5.5 0 10.12-1.82 13.49-4.94l-7.19-5.58c-1.82 1.22-4.15 1.94-6.3 1.94-6.23 0-11.57-3.88-13.28-9.18l-8.16 6.42C7.07 41.52 14.82 47 24 47z"/>
            </svg>
            Continue with Google
        </button>

        <button class="btn-social">
            <svg width="18" height="18" viewBox="0 0 814 1000">
                <path d="M788.1 340.9c-5.8 4.5-108.2 62.2-108.2 190.5 0 148.4 130.3 200.9 134.2 202.2-.6 3.2-20.7 71.9-68.7 141.9-42.8 61.6-87.5 123.1-155.5 123.1s-85.5-39.3-164-39.3c-76 0-103.7 40.8-165.9 40.8s-105.7-57.2-155.5-127.4C46 383.8 30 297.1 30 214c0-155.5 101.5-238.2 201.9-238.2 66.7 0 121.8 43.9 163.5 43.9 40.2 0 103.4-46.8 179.4-46.8 28.8 0 130.3 2.6 198.3 99.2z"/>
            </svg>
            Continue with Apple
        </button>

        <button class="btn-social">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2">
                <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.93-1.956 1.886v2.267h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/>
            </svg>
            Continue with Facebook
        </button>

        <p class="login-termos">
            Ao prosseguir, você concorda em receber ligações, mensagens do WhatsApp
            ou SMS, inclusive por meios automatizados, da Freehus e suas afiliadas
            para o número fornecido.
        </p>

    </div>
</main>

<script>
function toggleSenha() {
    const input = document.getElementById('inputSenha');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

<?php include 'includes/footer.php'; ?>
