<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitulo) ? htmlspecialchars($pageTitulo) . ' — FreeHus' : 'FreeHus' ?></title>
    <link rel="stylesheet" href="/freehus/css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>

<?php if (!isset($esconderNavbar)): ?>
<header class="navbar">
    <div class="navbar-logo">
        <a href="/freehus/home.php">FreeHus</a>
    </div>

    <nav class="navbar-menu">
        <a href="/freehus/home.php"><i class="ph ph-house"></i> Início</a>
        <a href="/freehus/buscar.php"><i class="ph ph-magnifying-glass"></i> Buscar</a>
        <a href="/freehus/historico.php"><i class="ph ph-clock-clockwise"></i> Histórico</a>
        <a href="/freehus/perfil.php"><i class="ph ph-user"></i> Perfil</a>
        <a href="/freehus/menu.php"><i class="ph ph-list"></i> Menu</a>
    </nav>
</header>
<?php endif; ?>
