<?php
require "conexao.php";

// Faz o cadastro
if (isset($_POST["cadastro"])) {
    $nome = trim($_POST["username"]);
    $senha = $_POST["password"];
    $senha2 = $_POST["password2"];

    if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $nome)) {
        $erro = "Use de 3 a 20 letras, números ou _.";
    } elseif (strlen($senha) < 6) {
        $erro = "A senha precisa ter pelo menos 6 caracteres.";
    } elseif ($senha != $senha2) {
        $erro = "As senhas não conferem.";
    } else {
        $busca = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $busca->execute([$nome]);
        if ($busca->fetch()) {
            $erro = "Esse usuário já existe.";
        } else {
            // A senha fica segura no banco
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $salvar = $pdo->prepare("INSERT INTO usuarios (usuario, senha) VALUES (?, ?)");
            $salvar->execute([$nome, $hash]);
            $_SESSION["usuario"] = $nome;
            header("Location: perfil.php");
            exit;
        }
    }
}

// Confere o login conferindo a senha que ta salva no banco
if (isset($_POST["login"])) {
    $busca = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $busca->execute([trim($_POST["username"])]);
    $conta = $busca->fetch(PDO::FETCH_ASSOC);

    if ($conta && password_verify($_POST["password"], $conta["senha"])) {
        $_SESSION["usuario"] = $conta["usuario"];
        header("Location: forum.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
    <head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar :: A TOCA DO INEXPLICÁVEL</title>
    <link rel="stylesheet" href="css/style.css"><script src="js/app.js" defer></script>
    </head>
    <body>
    <div class="wrap">
<?php include "topo.php"; ?>
    <main>
    <div class="tabs">
        <button type="button" class="btn tab active" data-target="loginBox">Login</button>
        <button type="button" class="btn tab" data-target="regBox">Cadastro</button>
    </div>
<?php if (!empty($erro)) echo '<p class="alert">'.h($erro).'</p>'; ?>
    <section id="loginBox" class="panel">
    <h2>&gt; LOGIN</h2>
    <form method="post">
        <label>Usuário <input type="text" name="username" required></label>
        <label>Senha <input type="password" name="password" required></label>
        <button class="btn" name="login">Entrar</button>
    </form></section>
    <section id="regBox" class="panel hidden">
    <h2>&gt; CADASTRO</h2>
    <form method="post">
        <label>Usuário <input type="text" name="username" pattern="[A-Za-z0-9_]{3,20}" required></label>
        <label>Senha <input type="password" name="password" minlength="6" required></label>
        <label>Repetir senha <input type="password" name="password2" minlength="6" required></label>
        <button class="btn" name="cadastro">Criar conta</button>
    </form></section>
    </main>
<?php include "rodape.php"; ?>
    </div> 
</body>
</html>