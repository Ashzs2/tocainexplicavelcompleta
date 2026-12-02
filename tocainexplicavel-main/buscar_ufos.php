<?php
// Busca dados da api pelo php 
$url = "https://ancient-mesa-60922.herokuapp.com/api/v1/reports";

// Pega
$resposta = file_get_contents($url);

// Envia pro java
header("Content-Type: application/json");
echo $resposta;
?>
