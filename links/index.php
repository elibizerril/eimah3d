<?php
$c = require __DIR__ . '/config.php';
$icons = require __DIR__ . '/icons.php';
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$wa = 'https://wa.me/' . preg_replace('/\D/', '', $c['whatsapp_numero'])
    . '?text=' . rawurlencode($c['whatsapp_mensagem']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['marca']) ?> · <?= e($c['subtitulo']) ?></title>
<meta name="description" content="<?= e($c['descricao']) ?>">
<meta property="og:title" content="<?= e($c['marca']) ?> · <?= e($c['subtitulo']) ?>">
<meta property="og:description" content="<?= e($c['descricao']) ?>">
<meta property="og:image" content="https://eimah3d.com.br/links/assets/logo.png">
<meta property="og:url" content="https://eimah3d.com.br/links/">
<link rel="canonical" href="https://eimah3d.com.br/links/">
<meta name="theme-color" content="#2ec5f2">
<link rel="icon" href="assets/apple-touch-icon.png">
<link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&display=swap">
<link rel="stylesheet" href="assets/style.css?v=2">
</head>
<body>
<main class="wrap">
  <header class="perfil">
    <div class="selo"><img class="logo" src="<?= e($c['logo']) ?>" alt="<?= e($c['marca']) ?> · <?= e($c['cidade']) ?>" width="480" height="480"></div>
    <h1 class="sr"><?= e($c['marca']) ?></h1>
    <p class="sub"><?= e($c['subtitulo']) ?></p>
    <p class="desc"><?= e($c['descricao']) ?></p>
  </header>

  <nav class="links" aria-label="Nossos canais">
<?php foreach ($c['links'] as $l): if (empty($l['ativo'])) continue;
    $url = $l['url'] === 'WHATSAPP' ? $wa : $l['url']; ?>
    <a class="btn btn-<?= e($l['id']) ?><?= !empty($l['destaque']) ? ' destaque' : '' ?>" href="<?= e($url) ?>" target="_blank" rel="noopener" data-link="<?= e($l['id']) ?>">
      <span class="ico"><?= $icons[$l['id']] ?? $icons['loja'] ?></span>
      <span class="txt"><strong><?= e($l['titulo']) ?></strong><small><?= e($l['texto']) ?></small></span>
      <span class="seta"><?= $icons['seta'] ?></span>
    </a>
<?php endforeach; ?>
  </nav>

  <footer class="rodape">© <?= date('Y') ?> <?= e($c['marca']) ?> · <?= e($c['cidade']) ?></footer>
</main>
</body>
</html>
