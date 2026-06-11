<?php
// ============================================
// historico.php — Histórico de Contratações
// ============================================
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit();
}

include 'config/conexao.php';

$usuario = $_SESSION['usuario_nome'] ?? '';
$filtro  = $_GET['filtro'] ?? 'todos';

// Monta a query com filtro por serviço (prepared statement)
if ($filtro !== 'todos' && !empty($filtro)) {
    $stmt = $conn->prepare("SELECT * FROM contratacoes WHERE usuario = ? AND servico = ? ORDER BY id DESC");
    $stmt->bind_param("ss", $usuario, $filtro);
} else {
    $stmt = $conn->prepare("SELECT * FROM contratacoes WHERE usuario = ? ORDER BY id DESC");
    $stmt->bind_param("s", $usuario);
}

$stmt->execute();
$resultado = $stmt->get_result();

// Busca todos os serviços distintos do usuário (para o filtro)
$stmtFiltros = $conn->prepare("SELECT DISTINCT servico FROM contratacoes WHERE usuario = ? ORDER BY servico");
$stmtFiltros->bind_param("s", $usuario);
$stmtFiltros->execute();
$servicos = $stmtFiltros->get_result();

$pageTitulo = "Histórico";
include 'includes/header.php';
?>

<div class="container historico-container">

    <div class="historico-topo">
        <h2>📋 Histórico de Contratações</h2>
        <p class="subtitulo">Olá, <strong><?= htmlspecialchars($usuario) ?></strong>! Veja seus pedidos abaixo.</p>
    </div>

    <!-- Filtros por tipo de serviço -->
    <div class="historico-filtros">
        <a href="historico.php?filtro=todos"
           class="filtro-btn <?= $filtro === 'todos' ? 'ativo' : '' ?>">
            Todos
        </a>
        <?php while ($s = $servicos->fetch_assoc()): ?>
            <a href="historico.php?filtro=<?= urlencode($s['servico']) ?>"
               class="filtro-btn <?= $filtro === $s['servico'] ? 'ativo' : '' ?>">
                <?= htmlspecialchars($s['servico']) ?>
            </a>
        <?php endwhile; ?>
    </div>

    <!-- Lista de contratações -->
    <?php if ($resultado->num_rows === 0): ?>
        <div class="historico-vazio">
            <p>😕 Nenhuma contratação encontrada.</p>
            <a href="home.php" class="btn" style="margin-top: 16px;">Contratar um serviço</a>
        </div>

    <?php else: ?>
        <div class="historico-lista">
            <?php while ($row = $resultado->fetch_assoc()): ?>
                <div class="historico-card">

                    <div class="historico-card-topo">
                        <span class="historico-icone">
                            <?= match($row['servico']) {
                                'Eletricista' => '🔌',
                                'Encanador'   => '🚿',
                                'Pedreiro'    => '🧱',
                                'Pintor'      => '🖌️',
                                'Diarista'    => '🧹',
                                'Jardineiro'  => '🌿',
                                'Marceneiro'  => '🪚',
                                default       => '🔧'
                            } ?>
                        </span>
                        <div>
                            <p class="historico-servico"><?= htmlspecialchars($row['servico']) ?></p>
                            <?php if (!empty($row['data'])): ?>
                                <p class="historico-data">
                                    <?= date('d/m/Y \à\s H:i', strtotime($row['data'])) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <span class="historico-status">Concluído</span>
                    </div>

                    <div class="historico-card-corpo">
                        <p><i class="ph ph-map-pin"></i> <?= htmlspecialchars($row['endereco']) ?></p>
                    </div>

                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <a href="home.php" class="btn"
       style="display:block; text-align:center; margin-top: 24px; background:#fff; color:var(--amarelo); border: 2px solid var(--amarelo);">
        ← Voltar ao início
    </a>

</div>

<?php
$stmt->close();
$stmtFiltros->close();
$conn->close();
include 'includes/footer.php';
?>
