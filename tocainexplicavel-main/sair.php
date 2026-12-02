<?php
// Termina a sessao e volta pro login
session_start();
session_destroy();
header("Location: index.php");
exit;
?>