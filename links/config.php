<?php
/* =========================================================
   CONFIGURAÇÃO DA PÁGINA DE LINKS  ·  eimah3d
   Edite SÓ este arquivo para trocar textos e links.
   Tudo que começa com "TROCAR_" ainda precisa ser preenchido.
   ========================================================= */

return [
    'marca'     => 'Ei Mah 3D',
    'subtitulo' => 'Gráfica & Impressão 3D',
    'cidade'    => 'Fortaleza-CE',
    'descricao' => 'Personalizados, impressos e peças 3D sob medida.',
    'logo'      => 'assets/logo.webp',  // versão PNG em assets/logo.png

    // WhatsApp: só números, com 55 + DDD + número. Ex.: 5511987654321
    'whatsapp_numero'   => '5585987212189',
    'whatsapp_mensagem' => 'Olá! Vim pelo link das redes sociais e quero fazer um orçamento.',

    // Ordem dos botões = ordem desta lista. Para esconder um, apague a linha ou use 'ativo' => false.
    'links' => [
        ['id' => 'whatsapp',      'titulo' => 'WhatsApp',       'texto' => 'Faça seu orçamento',  'url' => 'WHATSAPP', 'ativo' => true, 'destaque' => true],
        ['id' => 'loja',          'titulo' => 'Loja Online',    'texto' => 'eimah3d.com.br/loja',    'url' => 'https://eimah3d.com.br/loja', 'ativo' => true],
        ['id' => 'instagram',     'titulo' => 'Instagram',      'texto' => '@eimah3d',     'url' => 'https://www.instagram.com/eimah3d/', 'ativo' => true],
        ['id' => 'tiktok',        'titulo' => 'TikTok',         'texto' => '@eimah3d',     'url' => 'https://www.tiktok.com/@eimah3d', 'ativo' => true],
        ['id' => 'shopee',        'titulo' => 'Shopee',         'texto' => 'Nossa loja na Shopee', 'url' => 'https://shopee.com.br/eimah3d', 'ativo' => true],
        ['id' => 'mercadolivre',  'titulo' => 'Mercado Livre',  'texto' => 'Nossa loja no ML',    'url' => 'https://www.mercadolivre.com.br/pagina/citova6c', 'ativo' => true],
    ],
];
