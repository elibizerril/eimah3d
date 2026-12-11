/* =========================================================
   script.js · Ei Mah 3D · Cursos e Eventos de Tecnologia
   1) Filtra a tabela com os parâmetros que o formulário GET
      colocou na URL.
   2) Valida a faixa etária no formulário de inscrição (POST).
   3) Guarda o nome do aluno no navegador (localStorage e cookie)
      para simular a manutenção de sessão.
   ========================================================= */

const IDADE_MINIMA = 16;
const CHAVE_ALUNO = "eimah3d_aluno";

/* ---------------------------------------------------------
   1) FORMULÁRIO GET: lê os parâmetros da URL
   Ex.: index.html?termo=&area=modelagem&nivel=basico
   --------------------------------------------------------- */
function aplicarFiltroDaUrl() {
  const parametros = new URLSearchParams(window.location.search);
  const termo = (parametros.get("termo") || "").trim().toLowerCase();
  const area = parametros.get("area") || "";
  const nivel = parametros.get("nivel") || "";

  // Repõe os valores nos campos, para o usuário ver o filtro aplicado
  document.getElementById("busca-termo").value = termo;
  document.getElementById("busca-area").value = area;
  document.getElementById("busca-nivel").value = nivel;

  // Sem nenhum parâmetro, não há busca a fazer
  if (termo === "" && area === "" && nivel === "") {
    return;
  }

  const linhas = document.querySelectorAll("#tabela-cursos tbody tr");
  let encontrados = 0;

  for (const linha of linhas) {
    const textoLinha = linha.textContent.toLowerCase();
    const passaTermo = termo === "" || textoLinha.includes(termo);
    const passaArea = area === "" || linha.dataset.area === area;
    const passaNivel = nivel === "" || linha.dataset.nivel === nivel;

    if (passaTermo && passaArea && passaNivel) {
      linha.classList.remove("oculta");
      encontrados = encontrados + 1;
    } else {
      linha.classList.add("oculta");
    }
  }

  const resultado = document.getElementById("resultado-busca");
  resultado.hidden = false;
  if (encontrados > 0) {
    resultado.textContent = encontrados + " curso(s) encontrado(s) com os filtros da URL: " + window.location.search;
  } else {
    resultado.textContent = "Nenhum curso encontrado para esses filtros. Tente outra área ou nível.";
  }
}

/* ---------------------------------------------------------
   2) VALIDAÇÃO DE FAIXA ETÁRIA (formulário POST)
   --------------------------------------------------------- */
function mostrarMensagem(texto, tipo) {
  const mensagem = document.getElementById("mensagem");
  mensagem.textContent = texto;
  mensagem.className = "mensagem " + tipo;
  mensagem.hidden = false;
}

function validarInscricao(evento) {
  const nome = document.getElementById("nome").value.trim();
  const email = document.getElementById("email").value.trim();
  const curso = document.getElementById("curso").value;
  const senha = document.getElementById("senha").value;
  const campoIdade = document.getElementById("idade");
  const idade = Number(campoIdade.value);

  // Campos obrigatórios
  if (nome === "" || email === "" || curso === "" || campoIdade.value === "") {
    evento.preventDefault();
    mostrarMensagem("Preencha nome, e-mail, idade e curso para continuar.", "aviso");
    return;
  }

  if (senha.length < 6) {
    evento.preventDefault();
    mostrarMensagem("A senha precisa ter pelo menos 6 caracteres.", "aviso");
    return;
  }

  // Idade inválida (não numérica, zero ou negativa)
  if (!Number.isInteger(idade) || idade <= 0) {
    evento.preventDefault();
    campoIdade.classList.add("erro");
    mostrarMensagem("Informe uma idade válida, em anos.", "aviso");
    return;
  }

  if (idade < IDADE_MINIMA) {
    // Menor de 16: bloqueia o envio do formulário
    evento.preventDefault();
    const anosFaltando = IDADE_MINIMA - idade; // operador aritmético
    campoIdade.classList.add("erro");
    mostrarMensagem(
      "Inscrição não permitida: a idade mínima é " + IDADE_MINIMA +
      " anos. Faltam " + anosFaltando + " ano(s) para você poder se inscrever.",
      "aviso"
    );
  } else {
    // 16 anos ou mais: aluno elegível
    campoIdade.classList.remove("erro");
    registrarSessao(nome);

    /* Este protótipo não tem servidor para receber o POST em
       inscricao.php. Por isso o envio é interrompido aqui e a
       confirmação é mostrada na própria página. Num site real,
       bastaria remover a linha abaixo para o navegador enviar a
       requisição POST ao servidor. */
    evento.preventDefault();

    mostrarMensagem(
      "Inscrição confirmada! " + nome + ", você tem " + idade +
      " anos e está apto(a) para o curso \"" + curso + "\".",
      "sucesso"
    );
    mostrarSaudacao();
    document.getElementById("form-inscricao").reset();
  }
}

/* ---------------------------------------------------------
   3) SESSÃO SIMULADA: localStorage + cookie
   --------------------------------------------------------- */
function registrarSessao(nome) {
  // localStorage: fica salvo no navegador mesmo após fechar a aba
  localStorage.setItem(CHAVE_ALUNO, nome);

  // cookie: expira em 7 dias (7 dias x 24 h x 60 min x 60 s)
  const seteDiasEmSegundos = 7 * 24 * 60 * 60;
  document.cookie = CHAVE_ALUNO + "=" + encodeURIComponent(nome) +
    "; max-age=" + seteDiasEmSegundos + "; path=/; SameSite=Lax";
}

function lerCookie(nomeCookie) {
  const partes = document.cookie.split("; ");
  for (const parte of partes) {
    const [chave, valor] = parte.split("=");
    if (chave === nomeCookie) {
      return decodeURIComponent(valor);
    }
  }
  return null;
}

function encerrarSessao() {
  localStorage.removeItem(CHAVE_ALUNO);
  document.cookie = CHAVE_ALUNO + "=; max-age=0; path=/";
  document.getElementById("saudacao").hidden = true;
}

function mostrarSaudacao() {
  // Usa o localStorage; se ele estiver vazio, tenta o cookie
  const nomeSalvo = localStorage.getItem(CHAVE_ALUNO) || lerCookie(CHAVE_ALUNO);
  const saudacao = document.getElementById("saudacao");

  if (nomeSalvo) {
    saudacao.textContent = "Olá, " + nomeSalvo + "! Sua inscrição está registrada neste navegador.";
    const botaoSair = document.createElement("button");
    botaoSair.type = "button";
    botaoSair.className = "botao botao-pequeno";
    botaoSair.textContent = "Sair";
    botaoSair.addEventListener("click", encerrarSessao);
    saudacao.appendChild(botaoSair);
    saudacao.hidden = false;
  } else {
    saudacao.hidden = true;
  }
}

/* ---------------------------------------------------------
   Inicialização
   --------------------------------------------------------- */
document.addEventListener("DOMContentLoaded", function () {
  aplicarFiltroDaUrl();
  mostrarSaudacao();
  document.getElementById("form-inscricao").addEventListener("submit", validarInscricao);
  document.getElementById("idade").addEventListener("input", function () {
    this.classList.remove("erro");
  });
});
