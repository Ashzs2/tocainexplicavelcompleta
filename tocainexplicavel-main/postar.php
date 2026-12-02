<?php
require "conexao.php";
require "proteger.php";
$categorias = ["Fantasma", "OVNI / Alienígena", "Poltergeist", "Criatura estranha", "Voz / Sons", "Outro"];

// Salva o relato
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST["title"]);
    $texto = trim($_POST["body"]);
    $categoria = $_POST["category"];

    if (strlen($titulo) < 3 || strlen($titulo) > 80) {
        $erro = "O título precisa ter de 3 a 80 caracteres.";
    } elseif (strlen($texto) < 20 || strlen($texto) > 2000) {
        $erro = "O relato precisa ter de 20 a 2000 caracteres.";
    } elseif (!in_array($categoria, $categorias)) {
        $erro = "Escolha uma categoria válida.";
    } else {
        $salvar = $pdo->prepare("INSERT INTO relatos (autor, titulo, categoria, texto, data) VALUES (?, ?, ?, ?, ?)");
        $salvar->execute([$usuario, $titulo, $categoria, $texto, date("d/m/Y H:i")]);
        header("Location: forum.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark"><head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Postar relato :: A TOCA DO INEXPLICÁVEL</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/app.js" defer></script>
</head>
<body>
    <div class="wrap"><?php include "topo.php"; ?>
    <main>
    <section class="panel">
    <h2>&gt; NOVO RELATO SOBRENATURAL</h2>
    <?php if (!empty($erro)) echo '<p class="alert">'.h($erro).'</p>'; ?>
    <form method="post">
    <label>Título <input type="text" name="title" id="title" maxlength="80" required></label>
    <label>Categoria 
        <select name="category"><?php foreach ($categorias as $cat): ?>
            <option><?= h($cat) ?></option>
            <?php endforeach; ?></select>
    </label>
    <label>Seu relato 
        <textarea name="body" id="body" rows="8" maxlength="2000" required></textarea>
    </label>
    <p class="small">
        <span id="count">0</span>/2000 caracteres</p>
    <button class="btn">Enviar relato</button>
    </form>
    </section>
    </main>
<?php include "rodape.php"; ?>
    </div>
</body></html>