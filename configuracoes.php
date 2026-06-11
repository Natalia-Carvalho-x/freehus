<?php
// ============================================
// configuracoes.php — Configurações
// ============================================
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit;
}

$sucesso = $_GET['sucesso'] ?? null;
$pageTitulo = "Configurações";
include 'includes/header.php';
?>

<div class="container" style="max-width: 560px;">

    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/freehus/menu.php" style="color:var(--texto-suave); font-size:20px;">←</a>
        <h2 style="margin:0;">Configurações</h2>
    </div>

    <?php if ($sucesso === '1'): ?>
        <div class="alerta-sucesso">✅ Configurações salvas!</div>
    <?php endif; ?>

    <!-- Notificações -->
    <h3 class="perfil-secao-titulo">Notificações</h3>

    <div class="config-item">
        <div>
            <p class="config-titulo">Notificações por e-mail</p>
            <p class="config-sub">Receba atualizações sobre suas contratações</p>
        </div>
        <label class="config-toggle">
            <input type="checkbox" checked>
            <span class="config-slider"></span>
        </label>
    </div>

    <div class="config-item">
        <div>
            <p class="config-titulo">Notificações por SMS</p>
            <p class="config-sub">Alertas no seu telefone</p>
        </div>
        <label class="config-toggle">
            <input type="checkbox">
            <span class="config-slider"></span>
        </label>
    </div>

    <!-- Privacidade -->
    <h3 class="perfil-secao-titulo" style="margin-top:24px;">Privacidade</h3>

    <div class="config-item">
        <div>
            <p class="config-titulo">Compartilhar localização</p>
            <p class="config-sub">Permite encontrar prestadores próximos</p>
        </div>
        <label class="config-toggle">
            <input type="checkbox" checked>
            <span class="config-slider"></span>
        </label>
    </div>

    <!-- Conta -->
    <h3 class="perfil-secao-titulo" style="margin-top:24px;">Conta</h3>

    <a href="/freehus/perfil.php" class="config-link">
        🔑 Alterar senha
    </a>

    <a href="/freehus/sair.php" class="config-link" style="color:#e74c3c;">
        🚪 Encerrar conta
    </a>

</div>

<?php include 'includes/footer.php'; ?>
