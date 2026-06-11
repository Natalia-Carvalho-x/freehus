<?php
// ============================================
// home.php — Home com mapa Leaflet.js
// ============================================
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header("Location: /freehus/index.php");
    exit();
}

$usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$pageTitulo = "Início";
include 'includes/header.php';
?>

<!-- Leaflet.js CSS (mapa gratuito, sem API key) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Layout principal: painel + mapa lado a lado -->
<div class="home-wrapper">

    <!-- ========== PAINEL ESQUERDO ========== -->
    <div class="home-painel">

        <h2>Do que você precisa hoje?</h2>

        <form action="contratar.php" method="POST" class="home-form">

            <!-- Tipo de Serviço -->
            <div class="home-input-group">
                <span class="home-input-icon">○</span>
                <select name="servico" required class="home-input">
                    <option value="">Tipo de Serviço</option>
                    <option value="Eletricista">🔌 Eletricista</option>
                    <option value="Encanador">🚿 Encanador</option>
                    <option value="Pedreiro">🧱 Pedreiro</option>
                    <option value="Pintor">🖌️ Pintor</option>
                    <option value="Diarista">🧹 Diarista</option>
                    <option value="Jardineiro">🌿 Jardineiro</option>
                    <option value="Marceneiro">🪚 Marceneiro</option>
                </select>
            </div>

            <!-- Endereço (preenchido automaticamente pelo mapa) -->
            <div class="home-input-group">
                <span class="home-input-icon">□</span>
                <input
                    type="text"
                    name="endereco"
                    id="inputEndereco"
                    class="home-input"
                    placeholder="Seu endereço"
                    required
                >
            </div>

            <button type="submit" class="btn" style="margin-top: 16px;">
                Continuar
            </button>

        </form>

        <!-- Recentes -->
        <div class="home-secao">
            <button class="home-secao-titulo" id="btnRecentes">
                🕐 Recentes <span id="setaRecentes">▾</span>
            </button>
            <div id="listaRecentes" class="home-secao-lista oculto">
                <p class="home-secao-vazio">Nenhuma contratação recente.</p>
            </div>
        </div>

        <!-- Localizações favoritas -->
        <div class="home-secao">
            <div class="home-favorito" onclick="usarEndereco('Av. Fernando Cunha, 1562')">
                <span class="home-fav-icone">📍</span>
                <div>
                    <p class="home-fav-titulo">Localizações favoritas</p>
                    <p class="home-fav-sub">Av. Fernando Cunha - nº 1562...</p>
                </div>
            </div>
        </div>

        <!-- Selecionar no mapa -->
        <div class="home-secao">
            <div class="home-favorito" id="btnSelecionarMapa">
                <span class="home-fav-icone">🗺️</span>
                <div>
                    <p class="home-fav-titulo">Selecionar no mapa</p>
                    <p class="home-fav-sub">Clique no mapa para definir o endereço</p>
                </div>
            </div>
        </div>

    </div>
    <!-- ===================================== -->

    <!-- ========== MAPA ========== -->
    <div id="mapa" class="home-mapa"></div>
    <!-- ============================ -->

</div>

<?php include 'includes/footer.php'; ?>

<!-- Leaflet.js JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// ============================================
// Inicializa o mapa com Leaflet + OpenStreetMap
// ============================================

// Coordenadas iniciais (centro do Brasil — ajusta para sua cidade)
const lat  = -15.7801;
const lng  = -47.9292;
const zoom = 13;

// Cria o mapa
const mapa = L.map('mapa').setView([lat, lng], zoom);

// Camada de tiles do OpenStreetMap (gratuito, sem API key)
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(mapa);

// Marcador de posição atual
let marcador = null;

// Tenta pegar a localização real do usuário
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function(pos) {
            const userLat = pos.coords.latitude;
            const userLng = pos.coords.longitude;

            // Centraliza o mapa na posição real
            mapa.setView([userLat, userLng], 15);

            // Adiciona marcador
            marcador = L.marker([userLat, userLng])
                .addTo(mapa)
                .bindPopup('📍 Você está aqui')
                .openPopup();
        },
        function() {
            // Se o usuário negar a localização, mantém o centro padrão
            console.log('Localização não autorizada.');
        }
    );
}

// Clique no mapa para selecionar endereço
mapa.on('click', function(e) {
    const { lat, lng } = e.latlng;

    // Remove marcador anterior
    if (marcador) mapa.removeLayer(marcador);

    // Adiciona novo marcador
    marcador = L.marker([lat, lng])
        .addTo(mapa)
        .bindPopup('📍 Endereço selecionado')
        .openPopup();

    // Usa a API de geocodificação reversa do OpenStreetMap (gratuita)
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
        .then(res => res.json())
        .then(data => {
            const endereco = data.display_name ?? `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            document.getElementById('inputEndereco').value = endereco;
        })
        .catch(() => {
            document.getElementById('inputEndereco').value = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        });
});

// Usar endereço favorito
function usarEndereco(endereco) {
    document.getElementById('inputEndereco').value = endereco;
}

// Toggle recentes
document.getElementById('btnRecentes').addEventListener('click', function() {
    const lista = document.getElementById('listaRecentes');
    const seta  = document.getElementById('setaRecentes');
    lista.classList.toggle('oculto');
    seta.textContent = lista.classList.contains('oculto') ? '▾' : '▴';
});
</script>
