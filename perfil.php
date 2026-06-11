<?php
// ============================================
// perfil.php — Perfil do Usuário
// ============================================
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit;
}

include 'config/conexao.php';

$id   = $_SESSION['usuario_id'];
$erro    = $_GET['erro']    ?? null;
$sucesso = $_GET['sucesso'] ?? null;

// Busca os dados atuais do usuário
$stmt = $conn->prepare("SELECT nome, email, telefone, criado_em FROM usuarios WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Conta total de contratações do usuário
$stmtCount = $conn->prepare("SELECT COUNT(*) as total FROM contratacoes WHERE usuario = ?");
$stmtCount->bind_param("s", $usuario['nome']);
$stmtCount->execute();
$total = $stmtCount->get_result()->fetch_assoc()['total'];
$stmtCount->close();

$pageTitulo = "Meu Perfil";
include 'includes/header.php';
?>

<div class="container" style="max-width: 560px;">

    <!-- Avatar e nome -->
    <div class="perfil-topo">
        <div class="perfil-avatar">
            <?= strtoupper(substr($usuario['nome'], 0, 1)) ?>
        </div>
        <div>
            <h2><?= htmlspecialchars($usuario['nome']) ?></h2>
            <p class="subtitulo" style="margin:0;"><?= htmlspecialchars($usuario['email']) ?></p>
        </div>
    </div>

    <!-- Estatísticas -->
    <div class="perfil-stats">
        <div class="perfil-stat">
            <span class="perfil-stat-num"><?= $total ?></span>
            <span class="perfil-stat-label">Contratações</span>
        </div>
        <div class="perfil-stat">
            <span class="perfil-stat-num">
                <?= !empty($usuario['criado_em']) ? date('m/Y', strtotime($usuario['criado_em'])) : '—' ?>
            </span>
            <span class="perfil-stat-label">Membro desde</span>
        </div>
    </div>

    <!-- Mensagens -->
    <?php if ($sucesso === '1'): ?>
        <div class="alerta-sucesso">✅ Perfil atualizado com sucesso!</div>
    <?php elseif ($erro === 'campos_vazios'): ?>
        <div class="alerta-erro">❌ Nome não pode ficar vazio.</div>
    <?php elseif ($erro === 'senha_incorreta'): ?>
        <div class="alerta-erro">❌ Senha atual incorreta.</div>
    <?php elseif ($erro === 'senha_curta'): ?>
        <div class="alerta-erro">❌ Nova senha deve ter pelo menos 6 caracteres.</div>
    <?php endif; ?>

    <!-- Formulário de edição -->
    <form action="auth/perfil_process.php" method="POST" class="perfil-form">

        <h3 class="perfil-secao-titulo">Informações pessoais</h3>

        <label class="perfil-label">Nome completo</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

        <label class="perfil-label">E-mail</label>
        <input type="email" value="<?= htmlspecialchars($usuario['email']) ?>" disabled
               style="background: var(--fundo); color: var(--texto-suave); cursor: not-allowed;">

        <label class="perfil-label">Telefone</label>
        <input type="tel" name="telefone" value="<?= htmlspecialchars($usuario['telefone'] ?? '') ?>"
               placeholder="Seu telefone">

        <button type="submit" name="acao" value="dados" class="btn">
            Salvar alterações
        </button>

    </form>

    <!-- Alterar senha -->
    <form action="auth/perfil_process.php" method="POST" class="perfil-form" style="margin-top: 24px;">

        <h3 class="perfil-secao-titulo">Alterar senha</h3>

        <label class="perfil-label">Senha atual</label>
        <div class="campo-senha">
            <input type="password" name="senha_atual" id="senhaAtual" placeholder="Digite sua senha atual">
            <button type="button" class="btn-olho" onclick="toggle('senhaAtual')">👁️</button>
        </div>

        <label class="perfil-label">Nova senha</label>
        <div class="campo-senha">
            <input type="password" name="senha_nova" id="senhaNova" placeholder="Mínimo 6 caracteres">
            <button type="button" class="btn-olho" onclick="toggle('senhaNova')">👁️</button>
        </div>

        <button type="submit" name="acao" value="senha"
                class="btn" style="background:#fff; color:var(--amarelo); border: 2px solid var(--amarelo);">
            Alterar senha
        </button>

    </form>

    <!-- Links rápidos -->
    <div class="perfil-links">
        <a href="historico.php">📋 Ver histórico de contratações</a>
        <a href="sair.php" style="color: #e74c3c;">🚪 Sair da conta</a>
    </div>

</div>

<script>
function toggle(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

<?php
$conn->close();
include 'includes/footer.php';
?>
