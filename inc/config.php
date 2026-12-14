<?php
/* =========================================================
   CONFIGURAÇÃO DA PÁGINA PRINCIPAL  ·  eimah3d.com.br
   Edite SÓ este arquivo para trocar textos, produtos e fotos.
   Fotos: envie para a pasta assets/fotos/ e escreva o nome aqui.
   Se a foto ainda não existir, o site mostra um quadro "foto em breve".
   ========================================================= */

return [
    'marca'     => 'Ei Mah 3D',
    'cidade'    => 'Fortaleza-CE',
    'titulo'    => 'Gráfica e impressão 3D sob medida em Fortaleza',
    'frase'     => 'Do cartão de visita à peça 3D: a gente transforma sua ideia em coisa de verdade, com capricho e do seu jeito.',
    'descricao' => 'Ei Mah 3D: gráfica, impressão 3D, personalizados e brindes em Fortaleza-CE. Peça seu orçamento pelo WhatsApp.',

    // WhatsApp: só números, com 55 + DDD + número.
    'whatsapp_numero'   => '5585987212189',
    'whatsapp_exibir'   => '(85) 98721-2189',
    'whatsapp_mensagem' => 'Olá! Vim pelo site e quero fazer um orçamento.',

    'loja_url'  => '/loja/',
    'links_url' => '/links/',

    // Endereço / retirada. Deixe 'endereco' vazio ('') se não quiser mostrar rua.
    'endereco'  => '',                         // TROCAR_ ex.: 'Rua Tal, 123 · Bairro · Fortaleza-CE'
    'retirada'  => 'Retirada combinada em Fortaleza ou envio para todo o Brasil.',   // CONFIRMAR
    'horario'   => 'Atendimento pelo WhatsApp de segunda a sábado.',                 // CONFIRMAR

    'servicos' => [
        ['icone' => 'cubo',     'titulo' => 'Impressão 3D',  'texto' => 'Peças, miniaturas, protótipos e reposições impressas camada por camada, no tamanho e na cor que você precisa.'],
        ['icone' => 'grafica',  'titulo' => 'Gráfica',       'texto' => 'Cartões de visita, adesivos, etiquetas, banners e tudo que sua marca precisa no papel.'],
        ['icone' => 'lapis',    'titulo' => 'Personalizados','texto' => 'Topos de bolo, chaveiros, placas e presentes com nome, foto ou o tema que você escolher.'],
        ['icone' => 'presente', 'titulo' => 'Brindes',       'texto' => 'Lembrancinhas de festa e brindes para empresas, em pequenas ou grandes quantidades.'],
    ],

    // Destaques (aparecem na página principal e levam para a loja).
    // 'foto' => nome do arquivo em assets/fotos/. 'preco' ex.: '29,90' (vazio mostra "Ver preço na Shopee").
    // 'url' => link do anúncio (Shopee, ML ou a loja). Sem 'url', leva para a loja do site.
    'destaques' => [
        ['nome' => 'Sacola de papel personalizada', 'preco' => '', 'foto' => 'sacola.jpg', 'ativo' => true,
         'url' => 'https://shopee.com.br/Sacola-de-Papel-G-(35-x-23-x-9)-M-(16-x-23-x-6)-Personalizada-dos-2-lados-para-lojas-refor%C3%A7ada-i.838345614.22099709093'],
        ['nome' => 'Porta-terço Nossa Senhora Aparecida 3D', 'preco' => '', 'foto' => 'porta-terco-aparecida.jpg', 'ativo' => true,
         'url' => 'https://shopee.com.br/Porta-Ter%C3%A7o-Nossa-Senhora-Aparecida-17cm-com-Bandeja-Suporte-para-Ter%C3%A7o-e-Ros%C3%A1rio-Decora%C3%A7%C3%A3o-Religiosa-3D-i.838345614.58222239107'],
        ['nome' => 'Porta-terço Nossa Senhora branco "Ore e Confie"', 'preco' => '', 'foto' => 'porta-terco-branco.jpg', 'ativo' => true,
         'url' => 'https://shopee.com.br/Porta-Ter%C3%A7o-Nossa-Senhora-Branco-com-Bandeja-Decorativa-%E2%80%93-Ore-e-Confie-18-5cm-x-8cm-Altura-i.838345614.58222420503'],
        ['nome' => 'Enfeites de Natal 3D', 'preco' => '', 'foto' => 'enfeites-natal.jpg', 'ativo' => true,
         'url' => 'https://shopee.com.br/Enfeites-de-Natal-3D-Decorativos-Gato-Cachorro-Papai-Noel-Anjo-%C3%81rvore-Boneco-de-Neve-i.838345614.58223597797'],
    ],

    'passos' => [
        ['titulo' => 'Você pede',     'texto' => 'Mande sua ideia, foto ou referência pelo WhatsApp e receba o orçamento.'],
        ['titulo' => 'A gente produz','texto' => 'Aprovou? Imprimimos com cuidado e mostramos o resultado antes de entregar.'],
        ['titulo' => 'Você recebe',   'texto' => 'Retire em Fortaleza ou receba em casa, onde você estiver.'],
    ],

    // Banner com vídeo (aparece logo depois de "Como funciona"). 'ativo' => false esconde.
    'banner' => [
        'ativo'     => true,
        'titulo'    => 'Sacolas de papel personalizadas',
        'chamada'   => 'Valorize sua marca com uma sacola personalizada elegante, resistente e com acabamento profissional. Ideal para lojas, boutiques, presentes, eventos, feiras, cosméticos, roupas, acessórios e muito mais.',
        'video'     => 'assets/video/sacola.mp4',
        'capa'      => 'assets/video/sacola-capa.jpg',
        'tamanhos'  => [
            ['nome' => 'Sacola G', 'medida' => '35 × 23 × 9 cm',   'obs' => 'largura × altura × profundidade'],
            ['nome' => 'Sacola M', 'medida' => '16 × 23 × 6,5 cm', 'obs' => 'largura × altura × profundidade'],
        ],
        'especificacoes' => [
            ['Material', 'Papel branco offset 180g, reforçado'],
            ['Fundo', 'Reforçado'],
            ['Impressão', 'Colorida de alta qualidade, frente e verso'],
            ['Cor da sacola', 'Branca ou colorida (não fabricamos sacolas pretas)'],
            ['Alça', 'Poliéster branca ou preta'],
            ['Acabamento', 'Enviada montada e colada, pronta para uso'],
            ['Personalização', 'Impressão frente e verso com a arte do cliente, e customizações adicionais conforme a necessidade'],
        ],
        'diferenciais' => [
            'Impressão com excelente definição de cores',
            'Material resistente e de ótima apresentação',
            'Acabamento profissional',
            'Fortalece a identidade visual da sua empresa',
            'Produção personalizada com a arte do cliente',
        ],
        'fotos' => ['sacola-2.jpg', 'sacola-3.jpg', 'sacola.jpg', 'sacola-4.jpg', 'sacola-5.jpg'],
        'whatsapp_mensagem' => 'Olá! Vim pelo site e quero um orçamento de sacolas personalizadas.',
        'url' => 'https://shopee.com.br/Sacola-de-Papel-G-(35-x-23-x-9)-M-(16-x-23-x-6)-Personalizada-dos-2-lados-para-lojas-refor%C3%A7ada-i.838345614.22099709093',
    ],

    // PÁGINA EXCLUSIVA DAS SACOLAS (sacolas.php). Usa também os dados de 'banner' acima
    // (título, vídeo, medidas, especificações, diferenciais e link da Shopee).
    'sacolas' => [
        'fotos' => ['sacola-2.jpg', 'sacola-3.jpg', 'sacola.jpg', 'sacola-4.jpg', 'sacola-5.jpg', 'sacola-6.jpg'],

        // Vídeo (sem som, em loop) da seção "Veja em vídeo" (deixe 'video' => '' para esconder).
        'video'      => 'assets/video/sacola-site.mp4',
        'video_capa' => 'assets/video/sacola-site-capa.jpg',
        'video_titulo' => 'Veja a sacola de perto',
        'video_texto'  => 'Frente, lateral e por dentro: repare na impressão colorida em toda a volta, no papel firme, no fundo reforçado e na alça de poliéster.',

        // Para que serve cada tamanho (aparece embaixo da medida).
        'uso_tamanho' => [
            'Sacola G' => 'Roupas, calçados, caixas de presente e compras maiores.',
            'Sacola M' => 'Cosméticos, bijuterias, acessórios, doces e lembrancinhas.',
        ],

        // ONDE COMPRAR / VER PREÇOS (a página não mostra preço: manda para os anúncios).
        'shopee_url' => 'https://shopee.com.br/Sacola-de-Papel-G-(35-x-23-x-9)-M-(16-x-23-x-6)-Personalizada-dos-2-lados-para-lojas-refor%C3%A7ada-i.838345614.22099709093',
        'ml_url'     => 'https://www.mercadolivre.com.br/sacola-de-papel-personalizada-para-lojas-modelos-g-e-m/up/MLBU5865677049',
        'avaliacao'  => '4,9 de 5 · 76 avaliações · mais de 218 vendidas na Shopee',   // atualize de vez em quando ('' esconde)

        // Informações de compra (aparecem ao lado dos botões). Deixe a lista vazia para esconder.
        'compra' => [
            ['Vendida em', 'Kits de 20, 25 ou 30 sacolas. Para mais, é só adicionar mais kits.'],
            ['Opções', 'Média ou grande, personalizada ou branca lisa'],
            ['Acabamento', 'Normal ou laminada, com brilho ou fosca (novidade)'],
            ['Produção', 'Sob encomenda: envio cerca de 12 dias após a compra'],
            ['Envio', 'De Fortaleza-CE para todo o Brasil'],
            ['Pagamento', 'Pelas formas da Shopee e do Mercado Livre, inclusive parcelado no cartão'],
        ],

        // SACOLA LAMINADA (novidade). 'ativo' => false esconde tudo da laminada na página.
        'laminada' => [
            'ativo'  => true,
            'titulo' => 'Novidade: sacola laminada',
            'texto'  => 'A mesma sacola personalizada, agora com uma película de laminação por cima da impressão. Fica com cara de embalagem de grife e mais protegida no dia a dia.',
            'opcoes' => [
                ['nome' => 'Brilho', 'classe' => 'brilho', 'texto' => 'Cores mais vivas e um reflexo brilhante que chama atenção na vitrine.'],
                ['nome' => 'Fosco',  'classe' => 'fosco',  'texto' => 'Sem reflexo, com toque suave e visual elegante e moderno.'],
            ],
            'beneficios' => [
                'Protege a impressão contra riscos e desgaste',
                'Mais resistente a respingos e umidade',
                'Acabamento premium, ideal para marcas sofisticadas',
            ],
            'medida' => 'Grande (G) 35 × 23 × 9 cm e média (M) 16 × 23 × 6,5 cm',   // largura × altura × profundidade
            'video'  => 'assets/video/sacola-laminada.mp4',        // sem som, toca sozinho em loop
            'video_capa' => 'assets/video/sacola-laminada-capa.jpg',
            'fotos'  => ['laminada-1.jpg', 'laminada-2.jpg'],
            'url' => 'https://shopee.com.br/product/838345614/58275557097/',
        ],

        // Aviso em destaque no topo da página ('' esconde).
        'aviso' => 'Estamos em fim de ano: confira o prazo de produção antes de comprar e antecipe seu pedido.',

        // Avisos importantes (seção "Antes de comprar").
        'importante' => [
            'Fez a compra personalizada? Envie sua arte pelo chat logo em seguida. Você tem até 3 dias úteis; depois disso as sacolas são enviadas brancas lisas, sem personalização.',
            'Depois que recebemos a arte, mandamos uma prévia virtual para aprovação. Se não houver resposta em 1 dia útil, as sacolas são impressas conforme a prévia enviada.',
            'Por ser um produto personalizado, não é possível fazer devolução.',
            'Não fabricamos sacolas pretas.',
            'As cores podem variar um pouco conforme a tela do aparelho em que você vê a prévia.',
            'Para ajustes ou personalizações especiais, fale com a gente antes da compra.',
        ],

        // Quantidades que aparecem no formulário de orçamento.
        'qtd_opcoes' => [20, 25, 30, 60, 100, 200, 300, 500, 1000],   // quantidade de sacolas de cada kit

        // Frete grátis comprando pelo WhatsApp (0 desliga a regra).
        'frete_gratis_min' => 60,
        'frete_gratis_txt' => 'Comprando pelo WhatsApp, a partir de 60 sacolas o frete é grátis.',
        'frete_gratis_obs' => '*Consulte se essa condição está disponível para sua localização.',

        'usos' => ['Lojas de roupas', 'Boutiques', 'Cosméticos', 'Acessórios e bijuterias', 'Calçados', 'Presentes', 'Eventos e feiras', 'Docerias', 'Empresas e brindes'],

        'como_pedir' => [
            ['titulo' => 'Compre',        'texto' => 'Escolha o tamanho (M ou G), personalizada ou branca lisa, e o kit de 20, 25 ou 30 sacolas na Shopee ou no Mercado Livre.'],
            ['titulo' => 'Envie a arte',  'texto' => 'Logo depois da compra, mande pelo chat a arte e os dados que vão na sacola: telefone, redes sociais, endereço, QR Code.'],
            ['titulo' => 'Aprove a prévia','texto' => 'Conferimos tudo e enviamos uma prévia virtual. Com a sua aprovação, a sacola entra em produção.'],
            ['titulo' => 'Receba',        'texto' => 'As sacolas chegam montadas e coladas, prontas para usar, em qualquer lugar do Brasil.'],
        ],

        'arte' => [
            'Logo ou arte em boa qualidade (PDF, PNG em alta resolução, CDR ou AI)',
            'Impressão nos dois lados: frente e verso',
            'Dados extras que quiser: telefone, Instagram, endereço, site ou QR Code',
            'As cores da sua marca, para combinar sacola e alça',
        ],

        'faq' => [
            ['p' => 'Qual a quantidade mínima?', 'r' => 'As sacolas são vendidas em kits de 20, 25 ou 30 unidades. Para comprar mais, é só adicionar mais kits no anúncio.'],
            ['p' => 'Quanto tempo demora?', 'r' => 'É produção sob encomenda: o envio acontece cerca de 12 dias após a compra, mais o tempo do frete. No fim de ano a procura aumenta, então antecipe seu pedido.'],
            ['p' => 'A sacola vem montada?', 'r' => 'Sim. Ela é enviada montada e colada, com alça, pronta para uso.'],
            ['p' => 'A impressão é dos dois lados?', 'r' => 'Sim, a impressão é colorida, em alta qualidade, na frente e no verso.'],
            ['p' => 'Quais cores posso escolher?', 'r' => 'A sacola pode ser branca ou colorida, e a alça de poliéster é branca ou preta. Não fabricamos sacolas pretas.'],
            ['p' => 'Tem sacola sem personalização?', 'r' => 'Tem. Nos anúncios há as opções média e grande brancas lisas.'],
            ['p' => 'A sacola aguenta peso?', 'r' => 'Ela é feita em papel offset 180g com fundo reforçado. Gramatura é a espessura do papel: quanto menor, mais frágil a sacola. Por isso usamos papel mais grosso.'],
            ['p' => 'Posso devolver?', 'r' => 'Por ser um produto personalizado com a sua marca, não é possível fazer devolução. Por isso mandamos a prévia para você aprovar antes de imprimir.'],
            ['p' => 'O que é a sacola laminada?', 'r' => 'É a nossa sacola personalizada com uma película de laminação aplicada sobre a impressão. Ela deixa o acabamento mais bonito e protege a arte contra riscos e respingos. Você escolhe entre brilho ou fosco.'],
            ['p' => 'Brilho ou fosco: qual escolher?', 'r' => 'O brilho deixa as cores mais vivas e chamativas. O fosco é mais discreto e elegante, com toque suave e sem reflexo. Se ficar em dúvida, fale com a gente que ajudamos a escolher pela sua marca.'],
            ['p' => 'Tem frete grátis?', 'r' => 'Comprando pelo WhatsApp, a partir de 60 sacolas o frete é grátis. Consulte se essa condição está disponível para sua localização.'],
            ['p' => 'Onde vejo o preço?', 'r' => 'Os preços e o frete aparecem nos nossos anúncios da Shopee e do Mercado Livre, que também oferecem parcelamento no cartão.'],
        ],

        'whatsapp_mensagem' => 'Olá! Vim pela página das sacolas e quero um orçamento.',
    ],

    // Galeria de trabalhos feitos: arquivos em assets/fotos/ + legenda.
    'trabalhos' => [
        ['foto' => 'trabalho-1.jpg', 'legenda' => 'Jogo de equilíbrio dinossauro'],
        ['foto' => 'trabalho-2.jpg', 'legenda' => 'Raposa articulada'],
        ['foto' => 'trabalho-3.jpg', 'legenda' => 'Chaveiro Instagram NFC'],
        ['foto' => 'trabalho-4.jpg', 'legenda' => 'Porta-chaves de carro esportivo'],
        ['foto' => 'trabalho-5.jpg', 'legenda' => 'Chaveiros de celular coloridos'],
        ['foto' => 'trabalho-6.jpg', 'legenda' => 'Chaveiro alienígena'],
    ],

    'redes' => [
        ['id' => 'instagram',    'titulo' => 'Instagram',     'url' => 'https://www.instagram.com/eimah3d/'],
        ['id' => 'tiktok',       'titulo' => 'TikTok',        'url' => 'https://www.tiktok.com/@eimah3d'],
        ['id' => 'shopee',       'titulo' => 'Shopee',        'url' => 'https://shopee.com.br/eimah3d'],
        ['id' => 'mercadolivre', 'titulo' => 'Mercado Livre', 'url' => 'https://www.mercadolivre.com.br/pagina/citova6c'],
    ],
];
