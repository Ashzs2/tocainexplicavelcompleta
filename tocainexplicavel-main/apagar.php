<?php
require "conexao.php";
require "proteger.php";

// Apaga se for do user
$apagar = $pdo->prepare("DELETE FROM relatos WHERE id = ? AND autor = ?");
$apagar->execute([$_POST["id"], $usuario]);
header("Location: forum.php");
exit;
?>