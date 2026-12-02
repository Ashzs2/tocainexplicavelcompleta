<?php
// Nao deixa os anon entrar em guias restritas a users
if (!$usuario) {
    header("Location: index.php");
    exit;
}
?>