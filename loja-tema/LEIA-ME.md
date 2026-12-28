# Tema da loja (OpenCart 4.1.0.4)

Deixa `/loja` com o visual do site. O tema troca topo, rodapé e página inicial e aplica `loja.css` no resto; nenhum arquivo do OpenCart é alterado.

Gerar o pacote (o nome do arquivo precisa ser este):

    cd loja-tema/eimah3d && zip -r ../eimah3d.ocmod.zip install.json admin catalog

Instalar no painel: Extensions > Installer (enviar o zip e clicar em instalar), depois Extensions > Extensions > Themes > Tema Ei Mah 3D > instalar.
Para voltar ao visual antigo, desinstale o tema nessa mesma tela.
