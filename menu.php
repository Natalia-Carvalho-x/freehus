<?php
// ============================================
// menu.php — Menu Lateral do FreeHus
// ============================================
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit;
}

$nome = $_SESSION['usuario_nome'] ?? 'Usuário';

$pageTitulo = "Menu";
include 'includes/header.php';
?>

<div class="menu-wrapper">

    <!-- Cabeçalho do menu com avatar -->
    <div class="menu-topo">
        <div class="menu-avatar">
            <?= strtoupper(substr($nome, 0, 1)) ?>
        </div>
        <div>
            <p class="menu-nome"><?= htmlspecialchars($nome) ?></p>
            <a href="/freehus/perfil.php" class="menu-editar">Ver e editar perfil →</a>
        </div>
    </div>

    <!-- Itens do menu -->
    <nav class="menu-lista">

        <!-- Mensagens -->
        <a href="/freehus/mensagens.php" class="menu-item">
            <span class="menu-item-icone">💬</span>
            <span class="menu-item-texto">Mensagens</span>
            <span class="menu-item-seta">›</span>
        </a>

        <!-- Suas Informações -->
        <a href="/freehus/perfil.php" class="menu-item">
            <span class="menu-item-icone">👤</span>
            <span class="menu-item-texto">Suas Informações</span>
            <span class="menu-item-seta">›</span>
        </a>

        <!-- Pagamento -->
        <a href="/freehus/pagamento.php" class="menu-item">
            <span class="menu-item-icone">💳</span>
            <span class="menu-item-texto">Pagamento</span>
            <span class="menu-item-seta">›</span>
        </a>

        <!-- Contratações -->
        <a href="/freehus/historico.php" class="menu-item">
            <span class="menu-item-icone">📋</span>
            <span class="menu-item-texto">Contratações</span>
            <span class="menu-item-seta">›</span>
        </a>

        <!-- Configurações -->
        <a href="/freehus/configuracoes.php" class="menu-item">
            <span class="menu-item-icone">⚙️</span>
            <span class="menu-item-texto">Configurações</span>
            <span class="menu-item-seta">›</span>
        </a>

        <div class="menu-divisor"></div>

        <!-- Legal -->
        <a href="/freehus/legal.php" class="menu-item menu-item-suave">
            <span class="menu-item-icone">📄</span>
            <span class="menu-item-texto">Legal</span>
            <span class="menu-item-seta">›</span>
        </a>

        <!-- Sair -->
        <a href="/freehus/sair.php" class="menu-item menu-item-sair">
            <span class="menu-item-icone">🚪</span>
            <span class="menu-item-texto">Sair da conta</span>
        </a>

    </nav>

    <!-- Versão do app -->
    <p class="menu-versao">FreeHus v1.0 · 2026</p>

</div>

<?php include 'includes/footer.php'; ?>
