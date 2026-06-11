<?php
// ============================================
// legal.php — Termos e Política
// ============================================
$pageTitulo = "Legal";
include 'includes/header.php';
?>

<div class="container" style="max-width: 640px;">

    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/freehus/menu.php" style="color:var(--texto-suave); font-size:20px;">←</a>
        <h2 style="margin:0;">Legal</h2>
    </div>

    <div class="legal-secao">
        <h3>📄 Termos de Uso</h3>
        <p>O FreeHus é uma plataforma que conecta clientes a prestadores de serviços. Ao utilizar o aplicativo, você concorda com os presentes termos.</p>
        <p>O FreeHus não é responsável pela execução dos serviços contratados, atuando apenas como intermediador entre as partes.</p>
    </div>

    <div class="legal-secao">
        <h3>🔒 Política de Privacidade</h3>
        <p>Seus dados pessoais são utilizados exclusivamente para melhorar sua experiência na plataforma e não são compartilhados com terceiros sem seu consentimento.</p>
        <p>As senhas são armazenadas de forma criptografada e nunca em texto puro.</p>
    </div>

    <div class="legal-secao">
        <h3>📱 Sobre o FreeHus</h3>
        <p>Desenvolvido como projeto acadêmico da disciplina de Laboratório de Engenharia de Software.</p>
        <p style="color:var(--texto-suave); font-size:13px; margin-top:12px;">Versão 1.0 · 2026</p>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
