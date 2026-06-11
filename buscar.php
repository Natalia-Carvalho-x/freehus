<?php
// ============================================
// buscar.php — Busca de Prestadores
// ============================================
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit;
}

include 'config/conexao.php';

// Filtro por tipo de serviço
$filtro = $_GET['servico'] ?? '';
$busca  = trim($_GET['busca'] ?? '');

// Monta a query dinamicamente
if (!empty($filtro) && !empty($busca)) {
    $stmt = $conn->prepare("SELECT * FROM prestadores WHERE servico = ? AND (nome LIKE ? OR endereco LIKE ? OR descricao LIKE ?) ORDER BY criado_em DESC");
    $like = "%$busca%";
    $stmt->bind_param("ssss", $filtro, $like, $like, $like);
} elseif (!empty($filtro)) {
    $stmt = $conn->prepare("SELECT * FROM prestadores WHERE servico = ? ORDER BY criado_em DESC");
    $stmt->bind_param("s", $filtro);
} elseif (!empty($busca)) {
    $stmt = $conn->prepare("SELECT * FROM prestadores WHERE nome LIKE ? OR endereco LIKE ? OR descricao LIKE ? ORDER BY criado_em DESC");
    $like = "%$busca%";
    $stmt->bind_param("sss", $like, $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM prestadores ORDER BY criado_em DESC");
}

$stmt->execute();
$prestadores = $stmt->get_result();

$pageTitulo = "Buscar Prestadores";
include 'includes/header.php';
?>

<div class="container" style="max-width: 700px;">

    <h2>🔍 Buscar Prestadores</h2>
    <p class="subtitulo">Encontre o profissional certo para você.</p>

    <!-- Formulário de busca -->
    <form method="GET" action="buscar.php" class="busca-form">

        <div class="busca-linha">
            <input
                type="text"
                name="busca"
                placeholder="Buscar por nome, bairro..."
                value="<?= htmlspecialchars($busca) ?>"
                class="busca-input"
            >
            <button type="submit" class="btn busca-btn">Buscar</button>
        </div>

        <!-- Filtros por categoria -->
        <div class="historico-filtros" style="margin-top: 12px;">
            <a href="buscar.php" class="filtro-btn <?= empty($filtro) ? 'ativo' : '' ?>">
                Todos
            </a>
            <?php
            $categorias = ['Eletricista','Encanador','Pedreiro','Pintor','Diarista','Jardineiro','Marceneiro'];
            foreach ($categorias as $cat):
            ?>
                <a href="buscar.php?servico=<?= urlencode($cat) ?><?= !empty($busca) ? '&busca='.urlencode($busca) : '' ?>"
                   class="filtro-btn <?= $filtro === $cat ? 'ativo' : '' ?>">
                    <?= $cat ?>
                </a>
            <?php endforeach; ?>
        </div>

    </form>

    <!-- Resultados -->
    <div style="margin-top: 24px;">

        <?php if ($prestadores->num_rows === 0): ?>
            <div class="historico-vazio">
                <p>😕 Nenhum prestador encontrado.</p>
                <p style="font-size:13px; margin-top:8px;">Tente outro filtro ou categoria.</p>
            </div>

        <?php else: ?>
            <p style="font-size:13px; color:var(--texto-suave); margin-bottom:16px;">
                <?= $prestadores->num_rows ?> prestador(es) encontrado(s)
            </p>

            <div class="prestador-lista">
                <?php while ($p = $prestadores->fetch_assoc()): ?>
                    <div class="prestador-card">

                        <!-- Avatar e info -->
                        <div class="prestador-card-topo">
                            <div class="prestador-card-avatar">
                                <?= strtoupper(substr($p['nome'], 0, 1)) ?>
                            </div>
                            <div style="flex:1;">
                                <p class="prestador-card-nome"><?= htmlspecialchars($p['nome']) ?></p>
                                <p class="prestador-card-servico">
                                    <?= match($p['servico']) {
                                        'Eletricista' => '🔌',
                                        'Encanador'   => '🚿',
                                        'Pedreiro'    => '🧱',
                                        'Pintor'      => '🖌️',
                                        'Diarista'    => '🧹',
                                        'Jardineiro'  => '🌿',
                                        'Marceneiro'  => '🪚',
                                        default       => '🔧'
                                    } ?>
                                    <?= htmlspecialchars($p['servico']) ?>
                                </p>
                            </div>
                            <span class="pagamento-badge">Disponível</span>
                        </div>

                        <!-- Descrição -->
                        <?php if (!empty($p['descricao'])): ?>
                            <p class="prestador-card-desc">
                                <?= htmlspecialchars(substr($p['descricao'], 0, 120)) ?>
                                <?= strlen($p['descricao']) > 120 ? '...' : '' ?>
                            </p>
                        <?php endif; ?>

                        <!-- Rodapé do card -->
                        <div class="prestador-card-rodape">
                            <?php if (!empty($p['endereco'])): ?>
                                <span class="prestador-card-local">
                                    📍 <?= htmlspecialchars($p['endereco']) ?>
                                </span>
                            <?php endif; ?>

                            <?php if (!empty($p['telefone'])): ?>
                                <a href="https://wa.me/55<?= preg_replace('/\D/', '', $p['telefone']) ?>"
                                   target="_blank"
                                   class="prestador-card-wpp">
                                    💬 WhatsApp
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Botão contratar -->
                        <a href="home.php" class="btn"
                           style="display:block; text-align:center; margin-top:12px; padding:10px;">
                            Contratar este profissional
                        </a>

                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

    </div>

</div>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>
