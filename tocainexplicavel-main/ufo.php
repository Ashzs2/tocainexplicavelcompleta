<?php
require "conexao.php";
require "proteger.php";
?>
<!DOCTYPE html><html lang="pt-BR" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Radar OVNI :: A TOCA DO INEXPLICÁVEL</title><link rel="stylesheet" href="css/style.css"><script src="js/app.js" defer></script>
</head><body><div class="wrap"><?php include "topo.php"; ?><main><section class="panel">
<h2>&gt; RADAR DE OVNIs</h2><p>Clique para consultar um avistamento aleatório na base de dados pública.</p>
<button type="button" class="btn" id="scanBtn">[ ESCANEAR CÉU ]</button>
<p id="status" class="small"></p><div id="result" class="hidden">
<h3 id="uName"></h3><p class="small" id="uMeta"></p><p id="uDesc"></p>
<img id="uImg" alt="Imagem do avistamento" class="hidden"><p class="small" id="uCoords"></p>
<iframe id="uMap" title="Mapa do avistamento" loading="lazy"></iframe>
</div></section></main><?php include "rodape.php"; ?></div></body></html>