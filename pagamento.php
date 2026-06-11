<?php
// ============================================
// pagamento.php — Métodos de Pagamento
// ============================================
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit;
}

$pageTitulo = "Pagamento";
include 'includes/header.php';
?>

<div class="container" style="max-width: 560px;">

    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/freehus/menu.php" style="color:var(--texto-suave); font-size:20px;">←</a>
        <h2 style="margin:0;">Pagamento</h2>
    </div>

    <!-- Métodos salvos -->
    <h3 class="perfil-secao-titulo">Métodos salvos</h3>

    <div class="pagamento-card">
        <span class="pagamento-icone">💳</span>
        <div>
            <p class="pagamento-titulo">Cartão de crédito</p>
            <p class="pagamento-sub">Nenhum cartão cadastrado</p>
        </div>
        <button class="pagamento-btn-add">+ Adicionar</button>
    </div>

    <div class="pagamento-card">
        <span class="pagamento-icone">📱</span>
        <div>
            <p class="pagamento-titulo">Pix</p>
            <p class="pagamento-sub">Pagamento instantâneo</p>
        </div>
        <span class="pagamento-badge">Disponível</span>
    </div>

    <div class="pagamento-card">
        <span class="pagamento-icone">🏦</span>
        <div>
            <p class="pagamento-titulo">Boleto bancário</p>
            <p class="pagamento-sub">Prazo de até 3 dias úteis</p>
        </div>
        <span class="pagamento-badge">Disponível</span>
    </div>

    <!-- Informação -->
    <div class="alerta-sucesso" style="margin-top: 24px; background: #fff8e1; border-color: var(--amarelo); color: #7d5a00;">
        💡 O pagamento é combinado diretamente com o prestador após a confirmação do serviço.
    </div>

</div>

<?php include 'includes/footer.php'; ?>
