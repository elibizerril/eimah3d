<?php
$c = require __DIR__ . '/inc/config.php';
$redesIco = require __DIR__ . '/inc/icons-redes.php';
require __DIR__ . '/inc/funcoes.php';
$b = $c['banner'] ?? null;
$destaques = array_filter($c['destaques'], fn($d) => !empty($d['ativo']));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Impressão 3D, Gráfica e Sacolas Personalizadas em Fortaleza · <?= e($c['marca']) ?></title>
<meta name="description" content="<?= e($c['descricao']) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($c['marca']) ?> · Impressão 3D, Gráfica e Sacolas Personalizadas">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?= e($c['marca']) ?>">
<meta property="og:description" content="<?= e($c['descricao']) ?>">
<meta property="og:image" content="https://eimah3d.com.br/assets/logo.png">
<meta property="og:url" content="https://eimah3d.com.br/">
<link rel="canonical" href="https://eimah3d.com.br/">
<meta name="theme-color" content="#2ec5f2">
<link rel="icon" href="assets/apple-touch-icon.png">
<link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="assets/site.css?v=2">
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    '@id' => 'https://eimah3d.com.br/#empresa',
    'name' => $c['marca'],
    'description' => $c['descricao'],
    'url' => 'https://eimah3d.com.br/',
    'logo' => 'https://eimah3d.com.br/assets/logo.png',
    'image' => 'https://eimah3d.com.br/assets/logo.png',
    'telephone' => '+' . $c['whatsapp_numero'],
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Fortaleza', 'addressRegion' => 'CE', 'addressCountry' => 'BR'],
    'areaServed' => [['@type' => 'City', 'name' => 'Fortaleza'], ['@type' => 'Country', 'name' => 'Brasil']],
    'knowsAbout' => ['Impressão 3D', 'Sacolas de papel personalizadas', 'Gráfica', 'Porta-terço 3D', 'Enfeites de Natal 3D', 'Chaveiros personalizados', 'Brindes personalizados'],
    'sameAs' => array_values(array_map(fn($r) => $r['url'], $c['redes'])),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>

<header class="topo">
  <a class="marca" href="#inicio"><img src="assets/logo.webp" alt="<?= e($c['marca']) ?>" width="48" height="48"><span><?= e($c['marca']) ?></span></a>
  <nav class="menu" aria-label="Menu">
    <a href="#servicos">Serviços</a>
    <a href="#destaques">Produtos</a>
    <a href="#como">Como funciona</a>
    <a href="sacolas.php">Sacolas</a>
    <a href="#trabalhos">Trabalhos</a>
    <a class="menu-loja" href="<?= e($c['loja_url']) ?>">Loja</a>
  </nav>
</header>

<main id="inicio">
  <section class="hero">
    <div class="hero-txt">
      <p class="selo-cidade">Feito em <?= e($c['cidade']) ?></p>
      <h1><?= e($c['titulo']) ?></h1>
      <p class="frase"><?= e($c['frase']) ?></p>
      <div class="acoes">
        <a class="bt bt-amarelo" href="<?= e($c['loja_url']) ?>"><?= $ico['loja'] ?>Ver loja</a>
        <a class="bt bt-verde" href="<?= e(wa($c)) ?>" target="_blank" rel="noopener"><?= $ico['wa'] ?>Pedir orçamento</a>
      </div>
    </div>
    <div class="hero-arte" aria-hidden="true">
      <div class="placa"><img src="assets/logo.webp" alt="" width="480" height="480"></div>
      <svg class="impressora" viewBox="0 0 220 220">
        <rect x="18" y="14" width="184" height="192" rx="18" fill="#fff" stroke="#5a1d86" stroke-width="6"/>
        <rect x="18" y="14" width="184" height="30" rx="14" fill="#7b2fb5" stroke="#5a1d86" stroke-width="6"/>
        <circle cx="40" cy="29" r="5" fill="#ffd60a"/><circle cx="56" cy="29" r="5" fill="#2ec5f2"/>
        <rect x="34" y="58" width="152" height="10" rx="5" fill="#5a1d86"/>
        <g class="bico">
          <rect x="92" y="50" width="36" height="28" rx="6" fill="#ffd60a" stroke="#5a1d86" stroke-width="5"/>
          <path d="M104 78h12l-6 10z" fill="#ffa21f" stroke="#5a1d86" stroke-width="4" stroke-linejoin="round"/>
        </g>
        <g class="camadas">
          <rect x="78" y="160" width="64" height="12" rx="3" fill="#2ec5f2" stroke="#5a1d86" stroke-width="4"/>
          <rect x="82" y="148" width="56" height="12" rx="3" fill="#2ec5f2" stroke="#5a1d86" stroke-width="4"/>
          <rect x="86" y="136" width="48" height="12" rx="3" fill="#2ec5f2" stroke="#5a1d86" stroke-width="4"/>
          <rect x="91" y="124" width="38" height="12" rx="3" fill="#8ee6fb" stroke="#5a1d86" stroke-width="4"/>
        </g>
        <rect x="40" y="172" width="140" height="14" rx="5" fill="#ffd60a" stroke="#5a1d86" stroke-width="5"/>
      </svg>
      <span class="tag t1">sob medida</span>
      <span class="tag t2">PLA colorido</span>
    </div>
  </section>

  <section class="faixa" id="servicos">
    <div class="cab">
      <h2>O que a gente faz</h2>
      <p>Quatro jeitos de tirar sua ideia do papel. Ou de colocar nele.</p>
    </div>
    <div class="grade servicos">
<?php foreach ($c['servicos'] as $s): ?>
      <article class="cartao">
        <div class="cartao-ico"><?= $ico[$s['icone']] ?? $ico['cubo'] ?></div>
        <h3><?= e($s['titulo']) ?></h3>
        <p><?= e($s['texto']) ?></p>
        <a class="mini" href="<?= e(wa($c, 'Olá! Vim pelo site e quero um orçamento de ' . mb_strtolower($s['titulo']) . '.')) ?>" target="_blank" rel="noopener">Pedir orçamento →</a>
      </article>
<?php endforeach; ?>
    </div>
  </section>

  <section class="faixa faixa-branca" id="destaques">
    <div class="cab">
      <h2>Destaques da loja</h2>
      <p>Alguns queridinhos que já saem daqui. Tem muito mais na loja e sob encomenda.</p>
    </div>
    <div class="grade produtos">
<?php foreach ($destaques as $i => $d): $f = foto($d['foto']); $u = $d['url'] ?? ''; ?>
      <a class="produto" href="<?= e($u ?: $c['loja_url']) ?>"<?= $u ? ' target="_blank" rel="noopener"' : '' ?>>
        <div class="produto-foto cor<?= $i % 4 ?>">
          <?php if ($f): ?><img src="<?= e($f) ?>" alt="<?= e($d['nome']) ?>" loading="lazy"><?php else: ?><span class="sem-foto"><?= $ico['cubo'] ?>foto em breve</span><?php endif; ?>
        </div>
        <h3><?= e($d['nome']) ?></h3>
        <p class="preco"><?= $d['preco'] !== '' ? 'R$ ' . e($d['preco']) : ($u ? 'Ver preço na Shopee →' : 'Sob consulta') ?></p>
      </a>
<?php endforeach; ?>
    </div>
    <p class="centro"><a class="bt bt-roxo" href="<?= e($c['loja_url']) ?>"><?= $ico['loja'] ?>Ver todos na loja</a></p>
  </section>

  <section class="faixa faixa-amarela" id="como">
    <div class="cab">
      <h2>Como funciona</h2>
      <p>Simples assim, sem complicação.</p>
    </div>
    <ol class="passos">
<?php foreach ($c['passos'] as $i => $p): ?>
      <li><span class="num"><?= $i + 1 ?></span><h3><?= e($p['titulo']) ?></h3><p><?= e($p['texto']) ?></p></li>
<?php endforeach; ?>
    </ol>
  </section>

<?php if ($b && !empty($b['ativo'])): ?>
  <section class="banner" id="sacolas">
    <div class="banner-in">
      <div class="video-moldura">
        <video src="<?= e($b['video']) ?>" poster="<?= e($b['capa']) ?>" autoplay muted loop playsinline preload="metadata" aria-label="Vídeo das sacolas personalizadas"></video>
      </div>
      <div class="banner-txt">
        <p class="selo-novo">Gráfica · sob encomenda</p>
        <h2><?= e($b['titulo']) ?></h2>
        <p class="chamada-txt"><?= e($b['chamada']) ?></p>
        <div class="tamanhos">
<?php foreach ($b['tamanhos'] as $t): ?>
          <div class="tam"><strong><?= e($t['nome']) ?></strong><span><?= e($t['medida']) ?></span><small><?= e($t['obs']) ?></small></div>
<?php endforeach; ?>
        </div>
        <dl class="specs">
<?php foreach ($b['especificacoes'] as $sp): ?>
          <div><dt><?= e($sp[0]) ?></dt><dd><?= e($sp[1]) ?></dd></div>
<?php endforeach; ?>
        </dl>
        <ul class="difs">
<?php foreach ($b['diferenciais'] as $d): ?>
          <li><?= $ico['ok'] ?><?= e($d) ?></li>
<?php endforeach; ?>
        </ul>
        <div class="acoes">
          <a class="bt bt-roxo" href="sacolas.php">Ver preços e detalhes →</a>
          <a class="bt bt-verde" href="<?= e(wa($c, $b['whatsapp_mensagem'])) ?>" target="_blank" rel="noopener"><?= $ico['wa'] ?>Pedir orçamento</a>
          <?php if (!empty($b['url'])): ?><a class="bt bt-amarelo" href="<?= e($b['url']) ?>" target="_blank" rel="noopener"><?= $ico['loja'] ?>Ver na Shopee</a><?php endif; ?>
        </div>
      </div>
    </div>
    <div class="banner-fotos">
<?php foreach ($b['fotos'] as $bf): $f = foto($bf); if (!$f) continue; ?>
      <a href="<?= e($f) ?>" target="_blank" rel="noopener"><img src="<?= e($f) ?>" alt="Sacola personalizada" loading="lazy"></a>
<?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

  <section class="faixa" id="trabalhos">
    <div class="cab">
      <h2>Trabalhos que já saíram daqui</h2>
      <p>Mais fotos e vídeos no nosso <a href="https://www.instagram.com/eimah3d/" target="_blank" rel="noopener">Instagram @eimah3d</a>.</p>
    </div>
    <div class="galeria">
<?php foreach ($c['trabalhos'] as $i => $t): $f = foto($t['foto']); ?>
      <figure class="cor<?= $i % 4 ?>">
        <?php if ($f): ?><img src="<?= e($f) ?>" alt="<?= e($t['legenda']) ?>" loading="lazy"><?php else: ?><span class="sem-foto"><?= $ico['cubo'] ?>foto em breve</span><?php endif; ?>
        <figcaption><?= e($t['legenda']) ?></figcaption>
      </figure>
<?php endforeach; ?>
    </div>
  </section>

  <section class="chamada">
    <h2>Tem uma ideia? A gente imprime.</h2>
    <p>Manda pra gente pelo WhatsApp que respondemos com o orçamento.</p>
    <a class="bt bt-verde" href="<?= e(wa($c)) ?>" target="_blank" rel="noopener"><?= $ico['wa'] ?><?= e($c['whatsapp_exibir']) ?></a>
  </section>
</main>

<footer class="rodape">
  <div class="rod-col">
    <img src="assets/logo.webp" alt="<?= e($c['marca']) ?>" width="96" height="96">
    <p><strong><?= e($c['marca']) ?></strong> · Gráfica e Impressão 3D</p>
    <?php if ($c['endereco']): ?><p><?= e($c['endereco']) ?></p><?php endif; ?>
    <p><?= e($c['retirada']) ?></p>
    <p><?= e($c['horario']) ?></p>
  </div>
  <div class="rod-col">
    <h2>Fale com a gente</h2>
    <a class="rede" href="<?= e(wa($c)) ?>" target="_blank" rel="noopener"><span class="r-ico r-whatsapp"><?= $redesIco['whatsapp'] ?></span>WhatsApp <?= e($c['whatsapp_exibir']) ?></a>
<?php foreach ($c['redes'] as $r): ?>
    <a class="rede" href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><span class="r-ico r-<?= e($r['id']) ?>"><?= $redesIco[$r['id']] ?? '' ?></span><?= e($r['titulo']) ?></a>
<?php endforeach; ?>
  </div>
  <div class="rod-col">
    <h2>Navegue</h2>
    <a href="<?= e($c['loja_url']) ?>">Loja online</a>
    <a href="#servicos">Serviços</a>
    <a href="#como">Como funciona</a>
    <a href="sacolas.php">Sacolas personalizadas</a>
    <a href="<?= e($c['links_url']) ?>">Todos os nossos links</a>
  </div>
  <p class="copy">© <?= date('Y') ?> <?= e($c['marca']) ?> · <?= e($c['cidade']) ?></p>
</footer>

<a class="wa-flutuante" href="<?= e(wa($c)) ?>" target="_blank" rel="noopener" aria-label="Falar no WhatsApp"><?= $ico['wa'] ?></a>
</body>
</html>
