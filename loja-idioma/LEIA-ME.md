# Português do Brasil para a loja (OpenCart 4.1.0.4)

Traduz a loja, os e-mails aos clientes, o painel de administração e os nomes padrão do banco (estoque, situação do pedido, devolução e páginas do rodapé). Nenhum arquivo do OpenCart é alterado.

Gerar o pacote (o nome do arquivo precisa ser este):

    cd loja-idioma/portugues && zip -r ../portugues.ocmod.zip install.json admin catalog

Instalar no painel: Extensions > Installer (enviar o zip e clicar em instalar), depois Extensions > Extensions > Languages > Português completo (Ei Mah 3D) > instalar.
Se a loja já tiver um idioma `pt-br`, ele é aproveitado; senão, é criado. Desinstalar mantém o idioma e os textos cadastrados, só volta os textos da loja e do painel para inglês.
