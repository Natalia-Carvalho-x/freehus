<?php
// ============================================
// painel_prestador.php — Painel do Prestador
// ============================================
session_start();

if (!isset($_SESSION['prestador_id'])) {
    header("Location: /freehus/login_prestador.php");
    exit;
}

include 'config/conexao.php';

$nome    = $_SESSION['prestador_nome']    ?? '';
$servico = $_SESSION['prestador_servico'] ?? '';
$id      = $_SESSION['prestador_id'];

// Busca contratações do tipo de serviço do prestador
$stmt = $conn->prepare("SELECT * FROM contratacoes WHERE servico = ? ORDER BY id DESC LIMIT 20");
$stmt->bind_param("s", $servico);
$stmt->execute();
$contratacoes = $stmt->get_result();

$pageTitulo = "Painel do Prestador";
include 'includes/header.php';
?>

<div class="container" style="max-width: 700px;">

    <!-- Boas vindas -->
    <div class="prestador-boas-vindas">
        <div>
            <h2>Olá, <?= htmlspecialchars($nome) ?>! 👷</h2>
            <p class="subtitulo">Serviço oferecido: <strong><?= htmlspecialchars($servico) ?></strong></p>
        </div>
        <a href="sair_prestador.php" class="btn"
           style="width:auto; padding: 10px 20px; font-size:14px; background:#fff; color:var(--amarelo); border:2px solid var(--amarelo);">
            Sair
        </a>
    </div>

    <!-- Solicitações recebidas -->
    <h3 style="margin: 24px 0 12px; font-size:17px;">
        📥 Solicitações recebidas para "<?= htmlspecialchars($servico) ?>"
    </h3>

    <?php if ($contratacoes->num_rows === 0): ?>
        <div class="historico-vazio">
            <p>😕 Nenhuma solicitação recebida ainda.</p>
            <p style="font-size:13px; margin-top:8px;">Aguarde clientes solicitarem seu serviço.</p>
        </div>
    <?php else: ?>
        <div class="historico-lista">
            <?php while ($row = $contratacoes->fetch_assoc()): ?>
                <div class="historico-card">
                    <div class="historico-card-topo">
                        <span class="historico-icone">👤</span>
                        <div>
                            <p class="historico-servico"><?= htmlspecialchars($row['usuario']) ?></p>
                            <?php if (!empty($row['data'])): ?>
                                <p class="historico-data">
                                    <?= date('d/m/Y \à\s H:i', strtotime($row['data'])) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <span class="historico-status">Nova</span>
                    </div>
                    <div class="historico-card-corpo">
                        <p><i class="ph ph-map-pin"></i> <?= htmlspecialchars($row['endereco']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>
