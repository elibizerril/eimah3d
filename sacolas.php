<?php
$c = require __DIR__ . '/inc/config.php';
$redesIco = require __DIR__ . '/inc/icons-redes.php';
require __DIR__ . '/inc/funcoes.php';
$b = $c['banner'];
$s = $c['sacolas'];
$msg = $s['whatsapp_mensagem'];
$shopee = $s['shopee_url'] ?? ($b['url'] ?? '');
$ml = $s['ml_url'] ?? '';
$lam = (!empty($s['laminada']['ativo'])) ? $s['laminada'] : null;
$fotos = array_values(array_filter(array_map('foto', $s['fotos'])));
$desc = 'Sacolas de papel personalizadas frente e verso, tamanhos G (35×23×9 cm) e M, papel 180g reforçado, alça de poliéster, enviadas montadas. Opção laminada com brilho ou fosca. Kits de 20, 25 ou 30. Compre na Shopee ou no Mercado Livre.';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sacolas de papel personalizadas · <?= e($c['marca']) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta property="og:type" content="product">
<meta property="og:title" content="Sacolas de papel personalizadas · <?= e($c['marca']) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="https://eimah3d.com.br/<?= e($fotos[0] ?? 'assets/logo.png') ?>">
<meta property="og:url" content="https://eimah3d.com.br/sacolas.php">
<link rel="canonical" href="https://eimah3d.com.br/sacolas.php">
<meta name="theme-color" content="#ff7eb6">
<link rel="icon" href="assets/apple-touch-icon.png">
<link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="assets/site.css?v=2">
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'Product',
    'name' => $b['titulo'], 'description' => $desc,
    'image' => array_map(fn($f) => 'https://eimah3d.com.br/' . $f, $fotos),
    'brand' => ['@type' => 'Brand', 'name' => $c['marca']],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>

<header class="topo">
  <a class="marca" href="./"><img src="assets/logo.webp" alt="<?= e($c['marca']) ?>" width="48" height="48"><span><?= e($c['marca']) ?></span></a>
  <nav class="menu" aria-label="Menu">
    <a href="#video">Vídeo</a>
    <a href="#tamanhos">Tamanhos</a>
    <?php if ($lam): ?><a href="#laminada">Laminada</a><?php endif; ?>
    <a href="#comprar">Preços</a>
    <a href="#como-pedir">Como pedir</a>
    <a href="#duvidas">Dúvidas</a>
    <a class="menu-loja" href="#comprar">Comprar</a>
  </nav>
</header>

<main>
  <!-- TOPO DA PÁGINA -->
  <section class="banner sac-hero">
    <div class="banner-in">
      <div class="video-moldura">
        <video src="<?= e($b['video']) ?>" poster="<?= e($b['capa']) ?>" autoplay muted loop playsinline preload="metadata" aria-label="Vídeo das sacolas personalizadas"></video>
      </div>
      <div class="banner-txt">
        <p class="trilha"><a href="./">Início</a> › Sacolas personalizadas</p>
        <p class="selo-novo">Gráfica · sob encomenda</p>
        <?php if (!empty($s['aviso'])): ?><p class="sac-aviso"><strong>Atenção:</strong> <?= e($s['aviso']) ?></p><?php endif; ?>
        <h1><?= e($b['titulo']) ?></h1>
        <p class="chamada-txt"><?= e($b['chamada']) ?></p>
        <ul class="selos">
          <li>Impressão frente e verso</li>
          <li>Papel 180g reforçado</li>
          <li>Vai montada e colada</li>
          <li>Kits de 20, 25 ou 30 sacolas</li>
<?php if ($lam): ?>          <li class="selo-lam">Novo: laminada brilho ou fosca</li>
<?php endif; ?>
          <li>Envio para todo o Brasil</li>
        </ul>
        <div class="acoes">
          <a class="bt bt-amarelo" href="#comprar"><?= $ico['loja'] ?>Ver preços e comprar</a>
          <a class="bt bt-verde" href="<?= e(wa($c, $msg)) ?>" target="_blank" rel="noopener"><?= $ico['wa'] ?>Tirar dúvidas</a>
        </div>
        <?php if (!empty($s['avaliacao'])): ?><p class="sac-nota"><span aria-hidden="true">★★★★★</span> <?= e($s['avaliacao']) ?></p><?php endif; ?>
      </div>
    </div>
  </section>

<?php if (!empty($s['video']) && is_file(__DIR__ . '/' . $s['video'])): ?>
  <!-- VÍDEO -->
  <section class="faixa" id="video">
    <div class="sac-video">
      <div class="video-moldura sac-video-moldura">
        <video id="vidSacola" src="<?= e($s['video']) ?>" poster="<?= e($s['video_capa']) ?>" autoplay muted loop playsinline preload="metadata" aria-label="Vídeo mostrando a sacola personalizada"></video>
      </div>
      <div class="sac-video-txt">
        <h2><?= e($s['video_titulo']) ?></h2>
        <p><?= e($s['video_texto']) ?></p>
        <ul class="difs">
          <li><?= $ico['ok'] ?>Impressão colorida frente, verso e laterais</li>
          <li><?= $ico['ok'] ?>Papel offset 180g com fundo reforçado</li>
          <li><?= $ico['ok'] ?>Alça de poliéster, branca ou preta</li>
          <li><?= $ico['ok'] ?>Chega montada e colada, pronta para usar</li>
        </ul>
        <div class="acoes">
          <a class="bt bt-amarelo" href="#comprar"><?= $ico['loja'] ?>Quero a minha</a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

  <!-- FOTOS -->
  <section class="faixa faixa-branca" id="fotos">
    <div class="cab">
      <h2>Veja de perto</h2>
      <p>Sacolas que já saíram daqui com a marca dos nossos clientes. Toque na foto para ampliar.</p>
    </div>
    <div class="sac-fotos">
<?php foreach ($fotos as $f): ?>
      <a href="<?= e($f) ?>" target="_blank" rel="noopener"><img src="<?= e($f) ?>" alt="Sacola de papel personalizada" loading="lazy"></a>
<?php endforeach; ?>
    </div>
  </section>

  <!-- TAMANHOS + ESPECIFICAÇÕES -->
  <section class="faixa" id="tamanhos">
    <div class="cab">
      <h2>Dois tamanhos, um acabamento caprichado</h2>
      <p>Medidas em centímetros: largura × altura × profundidade (sanfona).</p>
    </div>
    <div class="sac-tams">
<?php foreach ($b['tamanhos'] as $i => $t): ?>
      <article class="sac-tam">
        <div class="sac-tam-ico cor<?= $i ? 2 : 1 ?>" aria-hidden="true">
          <svg viewBox="0 0 64 64"><path d="M22 22v-6a10 10 0 0 1 20 0v6" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/><path d="M10 22h44l-3 34H13z" fill="#fff" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/><text x="32" y="47" text-anchor="middle" font-size="18" font-weight="700" fill="currentColor"><?= e(substr($t['nome'], -1)) ?></text></svg>
        </div>
        <h3><?= e($t['nome']) ?></h3>
        <p class="sac-medida"><?= e($t['medida']) ?></p>
        <p><?= e($s['uso_tamanho'][$t['nome']] ?? '') ?></p>
      </article>
<?php endforeach; ?>
    </div>
    <div class="sac-duas">
      <dl class="specs">
<?php foreach ($b['especificacoes'] as $sp): ?>
        <div><dt><?= e($sp[0]) ?></dt><dd><?= e($sp[1]) ?></dd></div>
<?php endforeach; ?>
<?php if ($lam): ?>
        <div><dt>Laminação</dt><dd>Opcional: brilho ou fosca</dd></div>
<?php endif; ?>
      </dl>
      <div class="sac-box">
        <h3>Por que ter a sua</h3>
        <ul class="difs">
<?php foreach ($b['diferenciais'] as $d): ?>
          <li><?= $ico['ok'] ?><?= e($d) ?></li>
<?php endforeach; ?>
        </ul>
        <h3>Ideal para</h3>
        <ul class="sac-usos">
<?php foreach ($s['usos'] as $u): ?>
          <li><?= e($u) ?></li>
<?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

<?php if ($lam): ?>
  <!-- SACOLA LAMINADA -->
  <section class="faixa faixa-branca" id="laminada">
    <div class="lam-topo<?= !empty($lam['video']) ? '' : ' sem-video' ?>">
<?php if (!empty($lam['video'])): ?>
      <div class="video-moldura lam-video">
        <video class="auto-visivel" src="<?= e($lam['video']) ?>" poster="<?= e($lam['video_capa'] ?? '') ?>" autoplay muted loop playsinline preload="metadata" aria-label="Vídeo da sacola laminada"></video>
      </div>
<?php endif; ?>
      <div>
        <div class="cab">
          <p class="selo-novo">Novidade</p>
          <h2><?= e($lam['titulo']) ?></h2>
          <p><?= e($lam['texto']) ?></p>
          <?php if (!empty($lam['medida'])): ?><p class="lam-medida"><strong>Tamanhos:</strong> <?= e($lam['medida']) ?></p><?php endif; ?>
        </div>
        <div class="lam-opcoes">
<?php foreach ($lam['opcoes'] as $o): ?>
          <article class="lam-card">
            <div class="lam-amostra lam-<?= e($o['classe']) ?>" aria-hidden="true">
              <svg viewBox="0 0 120 120"><path d="M42 34v-8a18 18 0 0 1 36 0v8" fill="none" stroke="#5a1d86" stroke-width="6" stroke-linecap="round"/><path d="M18 34h84l-6 74H24z" fill="#2ec5f2" stroke="#5a1d86" stroke-width="6" stroke-linejoin="round"/><path d="M36 64h48M42 78h36" stroke="#fff" stroke-width="7" stroke-linecap="round"/></svg>
              <span class="lam-reflexo"></span>
            </div>
            <div>
              <h3>Laminada <?= e(mb_strtolower($o['nome'])) ?></h3>
              <p><?= e($o['texto']) ?></p>
            </div>
          </article>
<?php endforeach; ?>
        </div>
        <ul class="difs lam-difs">
<?php foreach ($lam['beneficios'] as $bn): ?>
          <li><?= $ico['ok'] ?><?= e($bn) ?></li>
<?php endforeach; ?>
        </ul>
        <div class="acoes">
          <?php if (!empty($lam['url'])): ?><a class="bt bt-shopee" href="<?= e($lam['url']) ?>" target="_blank" rel="noopener"><?= $ico['loja'] ?>Ver a laminada na Shopee</a><?php endif; ?>
          <a class="bt bt-verde" href="<?= e(wa($c, 'Olá! Vim pela página das sacolas e quero saber da sacola laminada.')) ?>" target="_blank" rel="noopener"><?= $ico['wa'] ?>Perguntar no WhatsApp</a>
        </div>
      </div>
    </div>
<?php $lamFotos = array_values(array_filter(array_map('foto', $lam['fotos'] ?? []))); if ($lamFotos): ?>
    <div class="lam-fotos">
<?php foreach ($lamFotos as $f): ?>
      <a href="<?= e($f) ?>" target="_blank" rel="noopener"><img src="<?= e($f) ?>" alt="Sacola laminada personalizada" loading="lazy"></a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </section>
<?php endif; ?>

  <!-- ONDE COMPRAR -->
  <section class="faixa faixa-amarela" id="comprar">
    <div class="cab">
      <h2>Veja o preço e compre</h2>
      <p>Os preços, o frete e o parcelamento estão nos nossos anúncios. Escolha onde prefere comprar.</p>
    </div>
    <div class="sac-precos-wrap">
      <div class="sac-lojas">
<?php if ($shopee): ?>
        <a class="sac-loja loja-shopee" href="<?= e($shopee) ?>" target="_blank" rel="noopener">
          <span class="r-ico r-shopee"><?= $redesIco['shopee'] ?? '' ?></span>
          <span><strong>Comprar na Shopee</strong><small>Ver preços e opções →</small></span>
        </a>
<?php endif; if ($lam && !empty($lam['url'])): ?>
        <a class="sac-loja loja-shopee" href="<?= e($lam['url']) ?>" target="_blank" rel="noopener">
          <span class="r-ico r-shopee"><?= $redesIco['shopee'] ?? '' ?></span>
          <span><strong>Sacola laminada na Shopee</strong><small>Brilho ou fosca · ver preços →</small></span>
        </a>
<?php endif; if ($ml): ?>
        <a class="sac-loja loja-ml" href="<?= e($ml) ?>" target="_blank" rel="noopener">
          <span class="r-ico r-mercadolivre"><?= $redesIco['mercadolivre'] ?? '' ?></span>
          <span><strong>Comprar no Mercado Livre</strong><small>Ver preços e opções →</small></span>
        </a>
<?php endif; ?>
        <?php if (!empty($s['avaliacao'])): ?><p class="sac-nota"><span aria-hidden="true">★★★★★</span> <?= e($s['avaliacao']) ?></p><?php endif; ?>
      </div>
<?php if (!empty($s['compra'])): ?>
      <dl class="specs sac-compra">
<?php foreach ($s['compra'] as $ci): ?>
        <div><dt><?= e($ci[0]) ?></dt><dd><?= e($ci[1]) ?></dd></div>
<?php endforeach; ?>
      </dl>
<?php endif; ?>
    </div>
  </section>

  <!-- COMO PEDIR -->
  <section class="faixa faixa-branca" id="como-pedir">
    <div class="cab">
      <h2>Como pedir</h2>
      <p>Do orçamento à sacola na sua loja, em quatro passos.</p>
    </div>
    <ol class="passos">
<?php foreach ($s['como_pedir'] as $i => $p): ?>
      <li><span class="num"><?= $i + 1 ?></span><h3><?= e($p['titulo']) ?></h3><p><?= e($p['texto']) ?></p></li>
<?php endforeach; ?>
    </ol>
    <div class="sac-arte">
      <h3>Sua arte: o que mandar</h3>
      <ul class="difs">
<?php foreach ($s['arte'] as $a): ?>
        <li><?= $ico['ok'] ?><?= e($a) ?></li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

<?php if (!empty($s['importante'])): ?>
  <!-- ANTES DE COMPRAR -->
  <section class="faixa" id="importante">
    <div class="cab">
      <h2>Antes de comprar, leia</h2>
      <p>Regras simples para sua sacola sair perfeita e no prazo.</p>
    </div>
    <ul class="sac-avisos">
<?php foreach ($s['importante'] as $im): ?>
      <li><?= e($im) ?></li>
<?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>

  <!-- MONTE SEU PEDIDO -->
  <section class="banner" id="orcamento">
    <div class="sac-form-wrap">
      <div class="cab">
        <h2>Pedido grande ou com dúvida?</h2>
        <p>Monte sua mensagem e fale direto com a gente no WhatsApp. Ela já vai pronta.</p>
      </div>
<?php $fgMin = (int)($s['frete_gratis_min'] ?? 0); if ($fgMin): ?>
      <div class="sac-frete">
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M4 14h24v18H4zM28 20h8l6 7v5H28z" fill="#ffd60a" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><circle cx="12" cy="34" r="4.5" fill="#fff" stroke="currentColor" stroke-width="3"/><circle cx="35" cy="34" r="4.5" fill="#fff" stroke="currentColor" stroke-width="3"/></svg>
        <p><strong>Frete grátis*</strong> <?= e($s['frete_gratis_txt']) ?><small><?= e($s['frete_gratis_obs']) ?></small></p>
      </div>
<?php endif; ?>
      <form class="sac-form" id="sacForm" action="https://wa.me/<?= e(preg_replace('/\D/', '', $c['whatsapp_numero'])) ?>" method="get" target="_blank">
        <input type="hidden" name="text" value="<?= e($msg) ?>">
        <fieldset>
          <legend>Tamanho</legend>
<?php foreach ($b['tamanhos'] as $i => $t): ?>
          <label class="opc"><input type="radio" name="tam" value="<?= e($t['nome'] . ' (' . $t['medida'] . ')') ?>"<?= $i ? '' : ' checked' ?>><span><?= e($t['nome']) ?><small><?= e($t['medida']) ?></small></span></label>
<?php endforeach; ?>
          <label class="opc"><input type="radio" name="tam" value="G e M"><span>Os dois<small>G e M</small></span></label>
        </fieldset>
        <label class="campo">Quantidade
          <select name="qtd" id="sacQtd">
<?php foreach ($s['qtd_opcoes'] as $q): $q = (int)$q; ?>
            <option value="<?= $q ?>">Kit <?= number_format($q, 0, ',', '.') ?> sacolas<?= ($fgMin && $q >= $fgMin) ? ' · frete grátis*' : '' ?></option>
<?php endforeach; ?>
          </select>
        </label>
<?php if ($fgMin): ?>
        <p class="sac-frete-aviso" id="sacFreteAviso" data-min="<?= $fgMin ?>" hidden>Este kit tem frete grátis pelo WhatsApp. <?= e($s['frete_gratis_obs']) ?></p>
<?php endif; ?>
<?php if ($lam): ?>
        <fieldset>
          <legend>Acabamento</legend>
          <label class="opc"><input type="radio" name="acab" value="Sem laminação" checked><span>Sem laminação</span></label>
<?php foreach ($lam['opcoes'] as $o): ?>
          <label class="opc"><input type="radio" name="acab" value="Laminada <?= e(mb_strtolower($o['nome'])) ?>"><span>Laminada <?= e(mb_strtolower($o['nome'])) ?></span></label>
<?php endforeach; ?>
        </fieldset>
<?php endif; ?>
        <fieldset>
          <legend>Cor da sacola</legend>
          <label class="opc"><input type="radio" name="cor" value="Branca" checked><span>Branca</span></label>
          <label class="opc"><input type="radio" name="cor" value="Colorida"><span>Colorida</span></label>
        </fieldset>
        <fieldset>
          <legend>Cor da alça</legend>
          <label class="opc"><input type="radio" name="alca" value="Branca" checked><span>Branca</span></label>
          <label class="opc"><input type="radio" name="alca" value="Preta"><span>Preta</span></label>
        </fieldset>
        <fieldset>
          <legend>Arte</legend>
          <label class="opc"><input type="radio" name="arte" value="Já tenho a arte pronta" checked><span>Já tenho</span></label>
          <label class="opc"><input type="radio" name="arte" value="Preciso de ajuda para criar a arte"><span>Preciso de ajuda</span></label>
        </fieldset>
        <label class="campo">Cidade de entrega <input type="text" name="cidade" placeholder="Ex.: Fortaleza-CE" autocomplete="address-level2"></label>
        <button class="bt bt-verde" type="submit"><?= $ico['wa'] ?>Enviar pelo WhatsApp</button>
        <p class="alt">Quer comprar agora? <?php if ($shopee): ?><a href="<?= e($shopee) ?>" target="_blank" rel="noopener">Shopee</a><?php endif; ?><?php if ($shopee && $ml): ?> ou <?php endif; ?><?php if ($ml): ?><a href="<?= e($ml) ?>" target="_blank" rel="noopener">Mercado Livre</a><?php endif; ?>.</p>
      </form>
    </div>
  </section>

  <!-- DÚVIDAS -->
  <section class="faixa faixa-branca" id="duvidas">
    <div class="cab">
      <h2>Dúvidas frequentes</h2>
    </div>
    <div class="faq">
<?php foreach ($s['faq'] as $i => $q): ?>
      <details<?= $i ? '' : ' open' ?>><summary><?= e($q['p']) ?></summary><p><?= e($q['r']) ?></p></details>
<?php endforeach; ?>
    </div>
  </section>

  <section class="chamada">
    <h2>Sua marca merece sair da loja com estilo.</h2>
    <p>Compre seu kit, mande sua logo e receba a prévia da sua sacola.</p>
    <div class="acoes centro-acoes">
      <?php if ($shopee): ?><a class="bt bt-shopee" href="<?= e($shopee) ?>" target="_blank" rel="noopener"><?= $ico['loja'] ?>Shopee</a><?php endif; ?>
      <?php if ($ml): ?><a class="bt bt-ml" href="<?= e($ml) ?>" target="_blank" rel="noopener"><?= $ico['loja'] ?>Mercado Livre</a><?php endif; ?>
      <a class="bt bt-verde" href="<?= e(wa($c, $msg)) ?>" target="_blank" rel="noopener"><?= $ico['wa'] ?><?= e($c['whatsapp_exibir']) ?></a>
    </div>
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
    <a class="rede" href="<?= e(wa($c, $msg)) ?>" target="_blank" rel="noopener"><span class="r-ico r-whatsapp"><?= $redesIco['whatsapp'] ?></span>WhatsApp <?= e($c['whatsapp_exibir']) ?></a>
<?php foreach ($c['redes'] as $r): ?>
    <a class="rede" href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><span class="r-ico r-<?= e($r['id']) ?>"><?= $redesIco[$r['id']] ?? '' ?></span><?= e($r['titulo']) ?></a>
<?php endforeach; ?>
  </div>
  <div class="rod-col">
    <h2>Navegue</h2>
    <a href="./">Página inicial</a>
    <a href="./#servicos">Serviços</a>
    <a href="<?= e($c['loja_url']) ?>">Loja online</a>
    <a href="<?= e($c['links_url']) ?>">Todos os nossos links</a>
  </div>
  <p class="copy">© <?= date('Y') ?> <?= e($c['marca']) ?> · <?= e($c['cidade']) ?></p>
</footer>

<a class="wa-flutuante" href="<?= e(wa($c, $msg)) ?>" target="_blank" rel="noopener" aria-label="Falar no WhatsApp"><?= $ico['wa'] ?></a>

<script>
(function () {
  // Vídeo da seção "Veja de perto": toca sozinho, sem som, quando aparece na tela,
  // fica em loop enquanto está visível e pausa quando o cliente rola para longe.
  var vids = document.querySelectorAll('#vidSacola, video.auto-visivel');
  if (!vids.length) return;
  function tocar(v) { v.muted = true; var p = v.play(); if (p && p.catch) p.catch(function () {}); }
  if ('IntersectionObserver' in window) {
    var visivel = new IntersectionObserver(function (es) {
      es.forEach(function (en) { if (en.isIntersecting) tocar(en.target); else en.target.pause(); });
    }, { threshold: 0.35 });
    vids.forEach(function (v) { visivel.observe(v); });
  } else { vids.forEach(tocar); }
})();
(function () {
  var f = document.getElementById('sacForm');
  if (!f) return;
  var sel = document.getElementById('sacQtd'), av = document.getElementById('sacFreteAviso');
  var fMin = av ? parseInt(av.getAttribute('data-min'), 10) : 0;
  function freteOk() { return fMin > 0 && sel && parseInt(sel.value, 10) >= fMin; }
  function atualiza() { if (av) av.hidden = !freteOk(); }
  if (sel) { sel.addEventListener('change', atualiza); atualiza(); }
  f.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var d = new FormData(f);
    var txt = 'Olá! Vim pela página das sacolas e quero um orçamento:\n'
      + '• Tamanho: ' + d.get('tam') + '\n'
      + '• Quantidade: kit ' + d.get('qtd') + ' sacolas' + (freteOk() ? ' (frete grátis a partir de ' + fMin + '; quero consultar para minha cidade)' : '') + '\n'
      + (d.get('acab') ? '• Acabamento: ' + d.get('acab') + '\n' : '')
      + '• Cor da sacola: ' + d.get('cor') + '\n'
      + '• Cor da alça: ' + d.get('alca') + '\n'
      + '• Arte: ' + d.get('arte')
      + (d.get('cidade') ? '\n• Entrega em: ' + d.get('cidade') : '');
    window.open('https://wa.me/<?= preg_replace('/\D/', '', $c['whatsapp_numero']) ?>?text=' + encodeURIComponent(txt), '_blank', 'noopener');
  });
})();
</script>
</body>
</html>
