const CHAVE_SESSAO = "pergByteSessao";
const URL_AUTH = "php/auth.php";

function mostrarMensagem(texto, tipo) {
  const mensagem = document.getElementById("mensagem");
  if (!mensagem) return;

  mensagem.textContent = texto;
  mensagem.className = tipo || "";
}

function limparMensagem() {
  const mensagem = document.getElementById("mensagem");
  if (!mensagem) return;

  mensagem.textContent = "";
  mensagem.className = "";
}

function trocarFormulario(id, botao) {
  document.querySelectorAll(".formulario").forEach(function (formulario) {
    formulario.classList.remove("ativo");
  });

  document.querySelectorAll(".aba").forEach(function (aba) {
    aba.classList.remove("ativa");
  });

  const alvo = document.getElementById(id);
  if (alvo) alvo.classList.add("ativo");
  if (botao) botao.classList.add("ativa");

  limparMensagem();
}

function cadastrar(event) {
  event.preventDefault();

  const formulario = event.target;
  const nome = formulario.nome.value.trim();
  const email = formulario.email.value.trim().toLowerCase();
  const senha = formulario.senha.value;
  const confirmacao = formulario.confirmacao.value;

  if (nome.length < 3) {
    mostrarMensagem("Digite seu nome completo.", "erro");
    return;
  }

  if (senha.length < 6) {
    mostrarMensagem("A senha precisa ter pelo menos 6 caracteres.", "erro");
    return;
  }

  if (senha !== confirmacao) {
    mostrarMensagem("A senha e a confirmação não são iguais.", "erro");
    return;
  }

  $.post(
    URL_AUTH,
    {
      acao: "cadastrar",
      nome: nome,
      email: email,
      senha: senha,
      confirmar_senha: confirmacao,
    },
    function (res) {
      if (!res) {
        mostrarMensagem("Resposta inválida do servidor.", "erro");
        return;
      }

      if (!res.ok) {
        mostrarMensagem(res.msg || "Não foi possível cadastrar.", "erro");
        return;
      }

      formulario.reset();
      const botaoLogin = document.querySelectorAll(".aba")[0];
      trocarFormulario("login", botaoLogin);
      mostrarMensagem(
        res.msg || "Cadastro realizado. Agora faça seu login.",
        "sucesso"
      );
    },
    "json"
  ).fail(function () {
    mostrarMensagem("Erro ao conectar com o servidor.", "erro");
  });
}

function entrar(event) {
  event.preventDefault();

  const formulario = event.target;
  const email = formulario.email.value.trim().toLowerCase();
  const senha = formulario.senha.value;

  $.post(
    URL_AUTH,
    {
      acao: "login",
      email: email,
      senha: senha,
    },
    function (res) {
      if (!res) {
        mostrarMensagem("Resposta inválida do servidor.", "erro");
        return;
      }

      if (!res.ok) {
        mostrarMensagem(res.msg || "E-mail ou senha incorretos.", "erro");
        return;
      }

      localStorage.setItem(
        CHAVE_SESSAO,
        JSON.stringify({
          email: email,
          perfil: res.data && res.data.perfil ? res.data.perfil : "leitor",
        })
      );

      mostrarMensagem(res.msg || "Login realizado com sucesso.", "sucesso");

      const destino =
        res.data && res.data.redirect ? res.data.redirect : "emprestimos.html";

      setTimeout(function () {
        window.location.href = destino;
      }, 700);
    },
    "json"
  ).fail(function () {
    mostrarMensagem("Erro ao conectar com o servidor.", "erro");
  });
}

function alterarSenha(event) {
  event.preventDefault();

  const formulario = event.target;
  const email = formulario.email.value.trim().toLowerCase();
  const senha = formulario.senha.value;
  const confirmacao = formulario.confirmacao.value;

  if (senha.length < 6) {
    mostrarMensagem("A nova senha precisa ter pelo menos 6 caracteres.", "erro");
    return;
  }

  if (senha !== confirmacao) {
    mostrarMensagem("A nova senha e a confirmação não são iguais.", "erro");
    return;
  }

  $.post(
    URL_AUTH,
    {
      acao: "recuperar_senha",
      email: email,
      nova_senha: senha,
      confirmar_senha: confirmacao,
    },
    function (res) {
      if (!res) {
        mostrarMensagem("Resposta inválida do servidor.", "erro");
        return;
      }

      if (!res.ok) {
        mostrarMensagem(res.msg || "Não foi possível alterar a senha.", "erro");
        return;
      }

      formulario.reset();
      const botaoLogin = document.querySelectorAll(".aba")[0];
      trocarFormulario("login", botaoLogin);
      mostrarMensagem(
        res.msg || "Senha alterada. Você já pode entrar.",
        "sucesso"
      );
    },
    "json"
  ).fail(function () {
    mostrarMensagem("Erro ao conectar com o servidor.", "erro");
  });
}
