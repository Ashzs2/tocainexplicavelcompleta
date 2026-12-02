<?php
require "conexao.php";
require "proteger.php";

// Salva os relatos no banco
$relatos = $pdo->query("SELECT * FROM relatos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$categorias = ["Fantasma", "OVNI / Alienígena", "Poltergeist", "Criatura estranha", "Voz / Sons", "Outro"];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
    <head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Relatos :: A TOCA DO INEXPLICÁVEL</title><link rel="stylesheet" href="css/style.css"><script src="js/app.js" defer></script>
    </head>
    <body>
        <div class="wrap"><?php include "topo.php"; ?><main>
    <section class="panel">
        <h2>&gt; RELATOS DA COMUNIDADE (<span id="total"><?= count($relatos) ?></span>)</h2>
    <div class="filters">
        <input type="text" id="search" placeholder="buscar nos relatos...">
    <select id="catFilter">
        <option value="">Todas as categorias</option>
<?php foreach ($categorias as $cat): ?>
    <option><?= h($cat) ?>
    </option><?php endforeach; ?>
        </select></div>
    <div id="list">
<?php foreach ($relatos as $r): ?>
    <article class="post" data-cat="<?= h($r['categoria']) ?>" data-text="<?= h(strtolower($r['titulo']." ".$r['texto']." ".$r['autor'])) ?>">
    <header>
        <strong><?= h($r['titulo']) ?></strong>
        <span class="small">[<?= h($r['categoria']) ?>] por <?= h($r['autor']) ?> em <?= h($r['data']) ?></span>
    </header>
    <p><?= nl2br(h($r['texto'])) ?></p>
<?php if ($r['autor'] == $usuario): ?>
    <form method="post" action="apagar.php">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="btn small-btn">Apagar</button>
    </form><?php endif; ?>
    </article>
<?php endforeach; ?>
    </div>
    <p id="empty" class="hidden">Nada encontrado nas profundezas...</p>
    </section>
    </main><?php include "rodape.php"; ?></div>   
    </body>
</html>