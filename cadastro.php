<?php
// ============================================
// cadastro.php — Tela de Cadastro do FreeHus
// ============================================
session_start();

// Se já está logado, vai pra home
if (isset($_SESSION['usuario'])) {
    header("Location: /freehus/home.php");
    exit;
}

// Captura mensagem de erro vinda do processo de cadastro
$erro   = $_GET['erro']   ?? null;
$sucesso = $_GET['sucesso'] ?? null;

$esconderNavbar = true;
$pageTitulo = "Criar Conta";
include 'includes/header.php';
?>

<!-- Header amarelo com logo -->
<div class="login-topo">
    <span class="login-logo">FreeHus</span>
</div>

<main class="login-wrapper">
    <div class="login-card">

        <h1>Criar sua conta</h1>
        <p class="subtitulo">É rápido, gratuito e sem complicação.</p>

        <!-- Mensagens de feedback -->
        <?php if ($erro === 'email_existe'): ?>
            <div class="alerta-erro">❌ Este e-mail já está cadastrado.</div>
        <?php elseif ($erro === 'campos_vazios'): ?>
            <div class="alerta-erro">❌ Preencha todos os campos obrigatórios.</div>
        <?php elseif ($erro === 'senha_curta'): ?>
            <div class="alerta-erro">❌ A senha deve ter pelo menos 6 caracteres.</div>
        <?php elseif ($sucesso === '1'): ?>
            <div class="alerta-sucesso">✅ Conta criada! Faça login para continuar.</div>
        <?php endif; ?>

        <!-- Formulário de cadastro -->
        <form action="auth/cadastro_process.php" method="POST">

            <input
                type="text"
                name="nome"
                placeholder="Seu nome completo"
                autocomplete="name"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Seu e-mail"
                autocomplete="email"
                required
            >

            <input
                type="tel"
                name="telefone"
                placeholder="Seu telefone (opcional)"
                autocomplete="tel"
            >

            <!-- Campo de senha com botão mostrar/ocultar -->
            <div class="campo-senha">
                <input
                    type="password"
                    name="senha"
                    id="inputSenha"
                    placeholder="Crie uma senha (mín. 6 caracteres)"
                    autocomplete="new-password"
                    required
                >
                <button type="button" class="btn-olho" onclick="toggleSenha()">👁️</button>
            </div>

            <button type="submit" class="btn">Criar conta</button>

        </form>

        <div class="separador">ou</div>

        <!-- Link para voltar ao login -->
        <a href="/freehus/index.php" class="link-login">
            Já tenho uma conta → Entrar
        </a>

        <p class="login-termos">
            Ao criar sua conta, você concorda com os termos de uso
            e a política de privacidade da FreeHus.
        </p>

    </div>
</main>

<script>
// Alterna visibilidade da senha
function toggleSenha() {
    const input = document.getElementById('inputSenha');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

<?php include 'includes/footer.php'; ?>
