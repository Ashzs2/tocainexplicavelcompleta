<?php
require "conexao.php";
require "proteger.php";
$busca = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
$busca->execute([$usuario]);
$dados = $busca->fetch(PDO::FETCH_ASSOC);

// Atualiza as infos do perfil
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["username"]);
    $aniversario = $_POST["birthday"] ?: null;
    $interesses = substr(trim($_POST["interests"]), 0, 300);
    $acredita = $_POST["believes"] ?? "talvez";

    $confere = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = ? AND usuario != ?");
    $confere->execute([$nome, $usuario]);

    if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $nome)) {
        $erro = "Use de 3 a 20 letras, números ou _.";
    } elseif ($confere->fetch()) {
        $erro = "Esse nome já está em uso.";
    } elseif ($aniversario && $aniversario > date("Y-m-d")) {
        $erro = "Data de aniversário inválida.";
    } else {
        $salvar = $pdo->prepare("UPDATE usuarios SET usuario=?, aniversario=?, interesses=?, acredita=? WHERE usuario=?");
        $salvar->execute([$nome, $aniversario, $interesses, $acredita, $usuario]);
        // Atualiza o nome e guarda na sessao local
        $_SESSION["usuario"] = $nome;
        header("Location: perfil.php?ok=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
    <head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfil :: A TOCA DO INEXPLICÁVEL</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/app.js" defer></script>
    </head>
    <body>
        <div class="wrap"><?php include "topo.php"; ?><main>
            <section class="panel">
    <h2>&gt; MEU PERFIL</h2>
<?php if (isset($_GET["ok"])): ?><p class="ok">Perfil atualizado com sucesso!</p><?php endif; ?>
<?php if (!empty($erro)) echo '<p class="alert">'.h($erro).'</p>'; ?>
    <form method="post">
    <label>Nome de usuário 
        <input type="text" name="username" value="<?= h($dados['usuario']) ?>" required>
    </label>
    <label>Aniversário 
        <input type="date" name="birthday" id="birthday" value="<?= h($dados['aniversario']) ?>" max="<?= date('Y-m-d') ?>">
    </label>
    <label>Idade (automática) 
        <input type="text" id="age" readonly>
    </label>
    <label>Interesses 
        <textarea name="interests" rows="3" maxlength="300"><?= h($dados['interesses']) ?></textarea>
    </label>
    <fieldset>
        <legend>Você acredita em vida extraterrestre?</legend>
    <label class="inline">
        <input type="radio" name="believes" value="sim" <?= $dados['acredita']=="sim"?"checked":"" ?>> Sim
    </label>
    <label class="inline">
        <input type="radio" name="believes" value="nao" <?= $dados['acredita']=="nao"?"checked":"" ?>> Não
    </label>
    <label class="inline">
        <input type="radio" name="believes" value="talvez" <?= $dados['acredita']=="talvez"?"checked":"" ?>> Talvez
    </label>
    </fieldset>
    <button class="btn">Salvar perfil</button>
    </form>
</section>
</main>
<?php include "rodape.php"; ?>
    </div>
</body>
</html>