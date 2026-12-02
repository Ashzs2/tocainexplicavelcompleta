<?php
// Conecta no banco
$pdo = new PDO("mysql:host=localhost;dbname=toca_inexplicavel;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
session_start();

// Se nao tiver conectado guarda como anon
$usuario = $_SESSION["usuario"] ?? null;

// Formata as mensagens bonitinhas sem aparecer os codigo
function h($texto) {
    return htmlspecialchars($texto ?? "", ENT_QUOTES, "UTF-8");
}
?>