# Português do Brasil para a loja (OpenCart 4.1.0.4)

Traduz os textos da loja, dos e-mails aos clientes e dos nomes padrão (estoque, situação do pedido, devolução e páginas do rodapé). O painel de administração continua em inglês. Nenhum arquivo do OpenCart é alterado.

Gerar o pacote (o nome do arquivo precisa ser este):

    cd loja-idioma/ptbr && zip -r ../ptbr.ocmod.zip install.json admin catalog

Instalar no painel: Extensions > Installer (enviar o zip e clicar em instalar), depois Extensions > Extensions > Languages > Português do Brasil (Ei Mah 3D) > instalar.
Se a loja já tiver um idioma `pt-br`, ele é aproveitado; senão, é criado. Desinstalar mantém o idioma e os textos cadastrados, só volta os textos da loja para inglês.
