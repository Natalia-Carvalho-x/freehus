<?php
// ============================================
// cadastro_prestador.php — Cadastro de Prestador
// ============================================
session_start();

$erro    = $_GET['erro']    ?? null;
$sucesso = $_GET['sucesso'] ?? null;

$esconderNavbar = true;
$pageTitulo = "Seja um Prestador";
include 'includes/header.php';
?>

<div class="login-topo">
    <span class="login-logo">FreeHus</span>
    <span class="login-topo-sub">Área do Prestador</span>
</div>

<main class="login-wrapper">
    <div class="login-card">

        <h1>Ofereça seus serviços</h1>
        <p class="subtitulo">Cadastre-se como prestador e receba clientes pelo FreeHus.</p>

        <!-- Mensagens de feedback -->
        <?php if ($erro === 'email_existe'): ?>
            <div class="alerta-erro">❌ Este e-mail já está cadastrado.</div>
        <?php elseif ($erro === 'campos_vazios'): ?>
            <div class="alerta-erro">❌ Preencha todos os campos obrigatórios.</div>
        <?php elseif ($erro === 'senha_curta'): ?>
            <div class="alerta-erro">❌ A senha deve ter pelo menos 6 caracteres.</div>
        <?php elseif ($sucesso === '1'): ?>
            <div class="alerta-sucesso">✅ Cadastro realizado! Faça login para continuar.</div>
        <?php endif; ?>

        <form action="auth/cadastro_prestador_process.php" method="POST">

            <input type="text" name="nome" placeholder="Seu nome completo" required>

            <input type="email" name="email" placeholder="Seu e-mail" required>

            <input type="tel" name="telefone" placeholder="Seu telefone (WhatsApp)">

            <!-- Tipo de serviço oferecido -->
            <select name="servico" required style="width:100%; padding:14px 16px; margin:8px 0; border:1.5px solid var(--borda); border-radius:var(--radius); font-size:15px; outline:none;">
                <option value="">Qual serviço você oferece?</option>
                <option value="Eletricista">🔌 Eletricista</option>
                <option value="Encanador">🚿 Encanador</option>
                <option value="Pedreiro">🧱 Pedreiro</option>
                <option value="Pintor">🖌️ Pintor</option>
                <option value="Diarista">🧹 Diarista</option>
                <option value="Jardineiro">🌿 Jardineiro</option>
                <option value="Marceneiro">🪚 Marceneiro</option>
            </select>

            <input type="text" name="endereco" placeholder="Sua cidade / bairro de atuação">

            <textarea
                name="descricao"
                placeholder="Descreva brevemente seus serviços e experiência..."
                rows="3"
                style="width:100%; padding:14px 16px; margin:8px 0; border:1.5px solid var(--borda); border-radius:var(--radius); font-size:15px; resize:vertical; font-family:inherit; outline:none;"
            ></textarea>

            <div class="campo-senha">
                <input type="password" name="senha" id="inputSenha"
                       placeholder="Crie uma senha (mín. 6 caracteres)" required>
                <button type="button" class="btn-olho" onclick="toggleSenha()">👁️</button>
            </div>

            <button type="submit" class="btn">Cadastrar como prestador</button>

        </form>

        <div class="separador">ou</div>

        <a href="/freehus/login_prestador.php" class="link-login">
            Já tenho cadastro → Entrar como prestador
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
