$(function () {
  const endpoint = "../php/cadastros_api.php";

  function escapar(valor) {
    return String(valor == null ? "" : valor).replace(/[&<>"']/g, function (caractere) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[caractere];
    });
  }

  function notificar(mensagem, sucesso) {
    if (window.Toastify) {
      Toastify({
        text: mensagem,
        duration: 3500,
        style: { background: sucesso ? "#198754" : "#dc3545" }
      }).showToast();
    } else {
      alert(mensagem);
    }
  }

  function enviar(dados) {
    return $.ajax({
      url: endpoint,
      method: "POST",
      data: dados,
      dataType: "json"
    }).fail(function (xhr) {
      const resposta = xhr.responseJSON;
      notificar(resposta && resposta.msg ? resposta.msg : "Não foi possível comunicar com o servidor.", false);
    });
  }

  const modulos = {
    "autores.php": {
      entidade: "autor", pesquisa: "#pesquisaAutores", resultados: "#respostas",
      modal: "#cadastrarAutor", formulario: "#formularioCadastroAutor", botao: "#btnCadastroAutor",
      campos: [
        { chave: "autor", seletor: "#nomeCadastroAutor", obrigatorio: true },
        { chave: "nacionalidade", seletor: "#nacionalidadeCadastroAutor" },
        { chave: "descricao", seletor: "#descricaoCadastroAutor" }
      ],
      titulo: "nome", detalhes: [["Nacionalidade", "nacionalidade"], ["Descrição", "descricao"]]
    },
    "editoras.php": {
      entidade: "editora", pesquisa: "#pesquisaEditoras", resultados: "#respostas",
      modal: "#cadastrarEditora", formulario: "#formularioCadastroEditora",
      campos: [
        { chave: "nome", seletor: "#nomeCadastroEditora", obrigatorio: true },
        { chave: "cnpj", seletor: "#cnpjCadastroEditora", obrigatorio: true },
        { chave: "telefone", seletor: "#telefoneCadastroEditora", obrigatorio: true },
        { chave: "email", seletor: "#emailCadastroEditora", obrigatorio: true },
        { chave: "endereco", seletor: "#enderecoCadastroEditora", obrigatorio: true }
      ],
      titulo: "nome", detalhes: [["CNPJ", "cnpj"], ["Telefone", "telefone"], ["E-mail", "email"], ["Endereço", "endereco"]]
    },
    "classificacoes.php": {
      entidade: "classificacao", pesquisa: "#pesquisaClassificacoes", resultados: "#respostas",
      modal: "#cadastrarClassificacao", formulario: "#formularioCadastroClassificacao",
      campos: [
        { chave: "codigoCDD", seletor: "#numeroCadastroClassificacao", obrigatorio: true },
        { chave: "nome", seletor: "#nomeCadastroClassificacao", obrigatorio: true },
        { chave: "descricao", seletor: "#descricaoCadastroClassificao" }
      ],
      titulo: "nome", detalhes: [["Código CDD", "codigoCDD"], ["Descrição", "descricao"]]
    },
    "estantes.php": {
      entidade: "estante", pesquisa: "#pesquisaEstantes", resultados: "#respostas",
      modal: "#cadastrarEstante", formulario: "#formularioCadastroEstante",
      campos: [
        { chave: "identificacao", seletor: "#identificacaoCadastroEstante", obrigatorio: true },
        { chave: "localizacao", seletor: "#localizacaoCadastroEstante", obrigatorio: true },
        { chave: "secao_id", seletor: "#secaoCadastroEstante" },
        { chave: "descricao", seletor: "#secaoDescricaoEstanteCadastro" }
      ],
      titulo: "identificacao", detalhes: [["Localização", "localizacao"], ["Seção", "secao_nome"], ["Descrição", "descricao"]]
    },
    "secoes.php": {
      entidade: "secao", pesquisa: "#pesquisaSecoes", resultados: "#respotas",
      modal: "#cadastrarSecao", formulario: "#formularioCadastroSecao",
      campos: [
        { chave: "nome", seletor: "#nomeCadastroSecao", obrigatorio: true },
        { chave: "sigla", seletor: "#siglaCadastroSecao", obrigatorio: true },
        { chave: "descricao", seletor: "#descricaoSecaoCadastro" }
      ],
      titulo: "nome", detalhes: [["Sigla", "sigla"], ["Descrição", "descricao"]]
    },
    "leitores.php": {
      entidade: "leitor", pesquisa: "#pesquisaLeitores", resultados: "#respostas",
      modal: "#cadastrarLeitor", formulario: "#formularioCadastroLeitor",
      campos: [
        { chave: "nome", seletor: "#nomeCadastroLeitor", obrigatorio: true },
        { chave: "email", seletor: "#emailCadastroLeitor", obrigatorio: true },
        { chave: "dataNascimento", seletor: "#dataNascimentoCadastroLeitor", obrigatorio: true },
        { chave: "cpf", seletor: "#cpfCadastroLeitor", obrigatorio: true },
        { chave: "senha", seletor: "#senhaCadastroLeitor", senha: true },
        { chave: "confirmarSenha", seletor: "#confirmarSenhaCadastroLeitor", senha: true }
      ],
      titulo: "nome", detalhes: [["E-mail", "email"], ["CPF", "cpf"], ["Nascimento", "dataNascimento"]]
    },
    "bibliotecarios.php": {
      entidade: "bibliotecario", pesquisa: "#pesquisaBibliotecarios", resultados: "#respostas",
      modal: "#cadastrarBibliotecario", formulario: "#formularioCadastroBibliotecario",
      campos: [
        { chave: "nome", seletor: "#nomeCadastroBibliotecario", obrigatorio: true },
        { chave: "email", seletor: "#emailCadastroBibliotecario", obrigatorio: true },
        { chave: "cpf", seletor: "#cpfCadastroBibliotecario", obrigatorio: true },
        { chave: "senha", seletor: "#senhaCadastroBibliotecario", senha: true },
        { chave: "confirmarSenha", seletor: "#confirmarSenhaCadastroBibliotecario", senha: true },
        { chave: "cargo", radio: 'input[name="cargo"]', obrigatorio: true }
      ],
      titulo: "nome", detalhes: [["E-mail", "email"], ["CPF", "cpf"], ["Cargo", "cargoLabel"]]
    }
  };

  const modulo = modulos[location.pathname.split("/").pop()];
  if (!modulo) return;

  const container = document.querySelector(modulo.resultados);
  const modal = document.querySelector(modulo.modal);
  const formulario = document.querySelector(modulo.formulario);
  if (!container || !modal || !formulario) return;

  let registros = [];
  let idEmEdicao = null;
  const botaoSalvar = modulo.botao
    ? document.querySelector(modulo.botao)
    : modal.querySelector(".modal-footer .btn-primary");

  function carregarOpcoes() {
    if (modulo.entidade !== "estante") return;
    $.getJSON(endpoint, { acao: "opcoes", entidade: modulo.entidade }, function (resposta) {
      if (!resposta.ok) return notificar(resposta.msg, false);
      const select = document.querySelector("#secaoCadastroEstante");
      select.innerHTML = '<option value="">Selecione uma seção</option>' +
        resposta.data.secoes.map(function (secao) {
          return '<option value="' + escapar(secao.id) + '">' + escapar(secao.nome) + '</option>';
        }).join("");
    }).fail(function () {
      notificar("Não foi possível carregar as seções.", false);
    });
  }

  function desenhar(registrosRecebidos) {
    registros = registrosRecebidos;
    if (!registros.length) {
      container.innerHTML = '<div class="alert alert-secondary">Nenhum cadastro encontrado.</div>';
      return;
    }
    container.innerHTML = registros.map(function (item) {
      const cargo = item.admin == 1 ? "Administrador" : "Comum";
      const detalhes = modulo.detalhes.map(function (detalhe) {
        const valor = detalhe[1] === "cargoLabel" ? cargo : item[detalhe[1]];
        return valor ? '<p class="mb-1"><strong>' + escapar(detalhe[0]) + ':</strong> ' + escapar(valor) + '</p>' : "";
      }).join("");
      return '<article class="card"><div class="card-body d-flex justify-content-between align-items-start gap-3">' +
        '<div><h5 class="mb-2">' + escapar(item[modulo.titulo]) + '</h5>' + detalhes + '</div>' +
        '<div class="d-flex gap-2 flex-shrink-0">' +
        '<button type="button" class="btn btn-success btn-sm editar-cadastro" data-id="' + escapar(item.id) + '">Editar</button>' +
        '<button type="button" class="btn btn-danger btn-sm excluir-cadastro" data-id="' + escapar(item.id) + '">Excluir</button>' +
        '</div></div></article>';
    }).join("");
  }

  function listar() {
    $.getJSON(endpoint, {
      acao: "listar",
      entidade: modulo.entidade,
      q: document.querySelector(modulo.pesquisa).value
    }, function (resposta) {
      if (!resposta.ok) {
        container.innerHTML = '<div class="alert alert-danger">' + escapar(resposta.msg) + '</div>';
        return;
      }
      desenhar(resposta.data || []);
    }).fail(function (xhr) {
      const resposta = xhr.responseJSON;
      container.innerHTML = '<div class="alert alert-danger">' +
        escapar(resposta && resposta.msg ? resposta.msg : "Não foi possível carregar os cadastros.") + '</div>';
    });
  }

  function limparFormulario() {
    formulario.reset();
    idEmEdicao = null;
    formulario.querySelectorAll('input[type="password"]').forEach(function (campo) {
      campo.required = true;
    });
    modal.querySelector(".modal-title").textContent = "Novo cadastro";
    botaoSalvar.textContent = "Cadastrar";
  }

  modal.addEventListener("show.bs.modal", function () {
    if (!idEmEdicao) limparFormulario();
  });
  modal.addEventListener("hidden.bs.modal", limparFormulario);

  if (botaoSalvar) {
    botaoSalvar.addEventListener("click", function () {
      if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
      }

      const dados = { acao: idEmEdicao ? "editar" : "criar", entidade: modulo.entidade };
      if (idEmEdicao) dados.id = idEmEdicao;
      modulo.campos.forEach(function (campo) {
        if (campo.radio) {
          const selecionado = formulario.querySelector(campo.radio + ":checked");
          dados[campo.chave] = selecionado ? selecionado.value : "";
        } else {
          dados[campo.chave] = document.querySelector(campo.seletor).value;
        }
      });

      enviar(dados).done(function (resposta) {
        notificar(resposta.msg, resposta.ok);
        if (resposta.ok) {
          bootstrap.Modal.getOrCreateInstance(modal).hide();
          limparFormulario();
          listar();
        }
      });
    });
  }

  container.addEventListener("click", function (evento) {
    const editar = evento.target.closest(".editar-cadastro");
    const excluir = evento.target.closest(".excluir-cadastro");
    if (editar) {
      const item = registros.find(function (registro) {
        return String(registro.id) === editar.dataset.id;
      });
      if (!item) return;
      idEmEdicao = item.id;
      modulo.campos.forEach(function (campo) {
        if (campo.senha) {
          const senha = document.querySelector(campo.seletor);
          senha.value = "";
          senha.required = false;
        } else if (campo.radio) {
          const radios = formulario.querySelectorAll(campo.radio);
          radios.forEach(function (radio) {
            radio.checked = radio.value === (item.admin == 1 ? "admin" : "comum");
          });
        } else {
          document.querySelector(campo.seletor).value = item[campo.chave] == null ? "" : item[campo.chave];
        }
      });
      modal.querySelector(".modal-title").textContent = "Editar cadastro";
      botaoSalvar.textContent = "Salvar alterações";
      bootstrap.Modal.getOrCreateInstance(modal).show();
      return;
    }
    if (excluir) {
      if (!confirm("Deseja remover este cadastro?")) return;
      enviar({ acao: "excluir", entidade: modulo.entidade, id: excluir.dataset.id }).done(function (resposta) {
        notificar(resposta.msg, resposta.ok);
        if (resposta.ok) listar();
      });
    }
  });

  const busca = document.querySelector(modulo.pesquisa);
  busca.addEventListener("input", listar);
  const botaoBusca = document.querySelector("#lupaAutor, #lupaEditora, #lupaClassificao, #lupaEstante, #lupaSecao, #lupaLeitor, #lupaBibliotecario");
  if (botaoBusca) botaoBusca.addEventListener("click", listar);
  carregarOpcoes();
  listar();
});