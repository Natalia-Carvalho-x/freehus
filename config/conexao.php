<?php
// Configurações do servidor MySQL (Laragon)
$host    = "localhost";
$usuario = "root";
$senha   = "";
$banco   = "freehus";

// Cria a conexão com o MySQL
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados.");
}

// Define o charset como UTF-8 (acentos funcionam corretamente)
$conn->set_charset("utf8");


?>
