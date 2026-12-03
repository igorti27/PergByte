$(function () {
  const base = "../php/";

  function escapeHtml(value) {
    return String(value ?? "").replace(/[&<>"']/g, function (char) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[char];
    });
  }

  function toast(message, ok) {
    if (window.Toastify) {
      Toastify({ text: message, duration: 3000, style: { background: ok ? "#198754" : "#dc3545" } }).showToast();
    } else {
      alert(message);
    }
  }

  function post(url, data) {
    return $.post(url, data, null, "json").fail(function (xhr) {
      const json = xhr.responseJSON;
      toast(json && json.msg ? json.msg : "Erro ao comunicar com o servidor.", false);
    });
  }

  function setOptions(select, items, valueKey, labelKey) {
    if (!select) return;
    select.innerHTML = items.map(function (item) {
      return '<option value="' + escapeHtml(item[valueKey]) + '">' + escapeHtml(item[labelKey]) + "</option>";
    }).join("");
  }

  function coverImage(isbn) {
    const normalized = String(isbn || "").replace(/\D/g, "");
    const knownCovers = {
      "9788535902778": "647501",
      "9788522005231": "15231561"
    };
    return knownCovers[normalized]
      ? "https://covers.openlibrary.org/b/id/" + knownCovers[normalized] + "-L.jpg?default=false"
      : "https://covers.openlibrary.org/b/isbn/" + encodeURIComponent(isbn) + "-L.jpg?default=false";
  }

  if (location.pathname.endsWith("/pesquisarlivros.php")) {
    const endpoint = "../php/pesquisalivros_api.php";
    const input = document.querySelector("#barraPesquisaLivros");
    const resposta = document.querySelector("#resposta");

    function buscar() {
      const termo = input ? input.value.trim() : "";
      $.getJSON(endpoint, { acao: "buscar", q: termo }, function (res) {
        if (!res.ok) {
          resposta.innerHTML = '<div class="alert alert-danger m-4">' + escapeHtml(res.msg) + "</div>";
          return;
        }

        if (!res.data.length) {
          resposta.innerHTML = '<div class="alert alert-secondary m-4">Nenhum livro encontrado.</div>';
          return;
        }

        resposta.innerHTML = '<div class="pesquisa-livros-grid">' + res.data.map(function (livro) {
          const capa = livro.isbn
            ? '<img class="capa-livro" src="' + escapeHtml(coverImage(livro.isbn)) + '" alt="Capa de ' + escapeHtml(livro.titulo) + '" onerror="this.hidden=true;this.nextElementSibling.hidden=false">'
            : "";
          return '<a class="livro-card-resumo" href="pesquisalivros.php?id=' + encodeURIComponent(livro.livro_id) + '">' +
            '<div class="livro-card-capa">' + capa + '<div class="capa-livro-fallback" hidden><span>PergByte</span><strong>' + escapeHtml(livro.titulo) + '</strong></div>' + (!livro.isbn ? '<div class="capa-livro-fallback"><span>PergByte</span><strong>' + escapeHtml(livro.titulo) + '</strong></div>' : "") + '</div>' +
            '<div class="livro-card-info"><h2>' + escapeHtml(livro.titulo) + "</h2>" +
            '<p><strong>Autor(es):</strong> ' + escapeHtml(livro.autores || "Não informado") + "</p>" +
            '<p><strong>Classificação:</strong> ' + escapeHtml(livro.genero_classificacao || "Não informada") + "</p>" +
            '<span class="livro-ver-detalhes">Ver detalhes <span aria-hidden="true">&rarr;</span></span></div></a>';
        }).join("") + "</div>";
      }).fail(function () {
        resposta.innerHTML = '<div class="alert alert-danger m-4">Não foi possível pesquisar os livros.</div>';
      });
    }

    if (input) {
      input.addEventListener("input", buscar);
    }
    document.querySelector("#formPesquisaLivros")?.addEventListener("submit", function (event) {
      event.preventDefault();
      buscar();
    });
    buscar();
  }

  if (location.pathname.endsWith("/pesquisalivros.php")) {
    const livroId = new URLSearchParams(location.search).get("id");
    const detalhe = document.querySelector("#detalheLivro");

    if (!livroId) {
      detalhe.innerHTML = '<div class="alert alert-warning">Selecione um livro no catálogo para ver os detalhes.</div>';
    } else {
      $.getJSON("../php/pesquisalivros_api.php", { acao: "detalhes", livro_id: livroId }, function (res) {
        if (!res.ok) {
          detalhe.innerHTML = '<div class="alert alert-warning">' + escapeHtml(res.msg) + "</div>";
          return;
        }

        const livro = res.data.livro;
        const capa = livro.isbn
          ? '<img class="detalhe-capa" src="' + escapeHtml(coverImage(livro.isbn)) + '" alt="Capa de ' + escapeHtml(livro.titulo) + '" onerror="this.hidden=true;this.nextElementSibling.hidden=false"><div class="capa-livro-fallback detalhe-capa-fallback" hidden><span>PergByte</span><strong>' + escapeHtml(livro.titulo) + '</strong></div>'
          : '<div class="capa-livro-fallback detalhe-capa-fallback"><span>PergByte</span><strong>' + escapeHtml(livro.titulo) + '</strong></div>';
        const exemplares = res.data.exemplares.length
          ? res.data.exemplares.map(function (item) {
            const status = item.disponibilidade === "disponivel" ? "Disponível" : item.disponibilidade === "emprestado" ? "Emprestado" : "Descartado";
            return '<tr><td>' + escapeHtml(item.numeroPatrimono) + '</td><td><span class="badge-status badge-' + escapeHtml(item.disponibilidade) + '">' + status + '</span></td><td>' + escapeHtml(item.estante || "Não informada") + '</td></tr>';
          }).join("")
          : '<tr><td colspan="3" class="text-center">Ainda não há exemplares cadastrados para este livro.</td></tr>';

        detalhe.innerHTML =
          '<article class="detalhe-card"><div class="detalhe-cabecalho">' + capa +
          '<div class="detalhe-resumo"><span class="catalogo-etiqueta">DETALHES DO LIVRO</span><h1>' + escapeHtml(livro.titulo) + '</h1>' +
          '<p class="detalhe-autor">' + escapeHtml(livro.autores || "Autor não informado") + '</p>' +
          '<div class="detalhe-etiquetas"><span>' + escapeHtml(livro.genero_classificacao || "Classificação não informada") + '</span><span>Indicação: ' + escapeHtml(livro.classificacaoIndicativa || "Livre") + '</span></div>' +
          '<p class="detalhe-edicoes"><strong>Edições:</strong> ' + escapeHtml(livro.edicoes || "Não informadas") + '</p>' +
          (livro.isbn ? '<p class="detalhe-isbn"><strong>ISBN:</strong> ' + escapeHtml(livro.isbn) + '</p>' : "") +
          '</div></div><section class="detalhe-sinopse"><h2>Sobre este livro</h2><p>' + escapeHtml(livro.sinopse || "Sinopse ainda não cadastrada.") + '</p></section>' +
          '<section class="detalhe-exemplares"><h2>Exemplares na biblioteca</h2><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Patrimônio</th><th>Status</th><th>Estante</th></tr></thead><tbody>' + exemplares + '</tbody></table></div></section></article>';
      }).fail(function () {
        detalhe.innerHTML = '<div class="alert alert-danger">Não foi possível carregar os detalhes do livro.</div>';
      });
    }
  }

  if (document.querySelector("#cadastrarLivro") || location.pathname.endsWith("/livros.php")) {
    const endpoint = base + "livros_crud_api.php";
    const container = document.querySelector("#respotas") || document.querySelector("#respostas");
    const formulario = document.querySelector("#formularioCadastroLivro");
    const botaoSalvar = document.querySelector("#cadastrarLivro .modal-footer .btn-primary");
    let livroEditandoId = null;
    let livrosCarregados = [];

    function listar(q) {
      $.getJSON(endpoint, { acao: "listar", q: q || "" }, function (res) {
        if (!res.ok) return toast(res.msg, false);
        livrosCarregados = res.data;
        container.innerHTML = res.data.length ? res.data.map(function (item) {
          return '<div class="card"><div class="card-body d-flex justify-content-between align-items-start gap-3">' +
            '<div><h5>' + escapeHtml(item.titulo) + '</h5><p class="mb-1">' + escapeHtml(item.autores || "Autor não informado") + '</p><p class="text-muted mb-0">' + escapeHtml(item.sinopse || "") + '</p></div>' +
            '<div class="d-flex gap-2"><button class="btn btn-success btn-sm editar-livro" data-id="' + item.id + '">Editar</button><button class="btn btn-danger btn-sm excluir-livro" data-id="' + item.id + '">Excluir</button></div></div></div>';
        }).join("") : '<div class="alert alert-secondary">Nenhum livro encontrado.</div>';
      });
    }

    $.getJSON(endpoint, { acao: "opcoes" }, function (res) {
      if (!res.ok) return;
      setOptions(document.querySelector("#classificacaoCadastroLivro"), res.data.classificacoes, "id", "nome");
      setOptions(document.querySelector("#autorCadastroLivro"), res.data.autores, "id", "autor");
    });

    botaoSalvar.addEventListener("click", function () {
      if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
      }
      const dados = {
        acao: livroEditandoId ? "editar" : "criar",
        titulo: $("#tituloCadastroLivro").val(),
        classificacaoIndicativa: $("#classificacaoCadastroLivro option:selected").text(),
        classificacao_id: $("#classificacaoCadastroLivro").val(),
        autor_ids: $("#autorCadastroLivro").val() || [],
        atualizar_autores: "1",
        sinopse: $("#sinopseCadastroLivro").val()
      };
      if (livroEditandoId) dados.id = livroEditandoId;
      post(endpoint, dados).done(function (res) {
        toast(res.msg, res.ok);
        if (res.ok) {
          bootstrap.Modal.getInstance(document.querySelector("#cadastrarLivro"))?.hide();
          formulario.reset();
          livroEditandoId = null;
          botaoSalvar.textContent = "Cadastrar Livro";
          listar();
        }
      });
    });
    document.querySelector("#cadastrarLivro").addEventListener("hidden.bs.modal", function () {
      livroEditandoId = null;
      formulario.reset();
      botaoSalvar.textContent = "Cadastrar Livro";
    });

    $("#pesquisaLivros, #lupaLivro").on("input click", function () {
      listar($("#pesquisaLivros").val());
    });

    $(container).on("click", ".excluir-livro", function () {
      if (!confirm("Deseja excluir este livro?")) return;
      post(endpoint, { acao: "excluir", id: $(this).data("id") }).done(function (res) { toast(res.msg, res.ok); if (res.ok) listar(); });
    });
    $(container).on("click", ".editar-livro", function () {
      const id = $(this).data("id");
      const livro = livrosCarregados.find(function (item) { return Number(item.id) === Number(id); });
      if (!livro) return;
      livroEditandoId = livro.id;
      $("#tituloCadastroLivro").val(livro.titulo);
      $("#sinopseCadastroLivro").val(livro.sinopse || "");
      $("#classificacaoCadastroLivro").val(livro.classificacao_id || "");
      $("#autorCadastroLivro").val(livro.autor_ids ? String(livro.autor_ids).split(",") : []);
      botaoSalvar.textContent = "Salvar alterações";
      bootstrap.Modal.getOrCreateInstance(document.querySelector("#cadastrarLivro")).show();
    });
    listar();
  }

  if (location.pathname.endsWith("/edicoes.php")) {
    const endpoint = base + "edicoes_crud_api.php";
    const container = document.querySelector("#respostas");
    const formulario = document.querySelector("#formularioCadastroEdicao");
    const botaoSalvar = $("#cadastrarEdicao .modal-footer .btn-primary");
    let edicaoEditandoId = null;
    let edicoesCarregadas = [];

    function listar() {
      $.getJSON(endpoint, { acao: "listar" }, function (res) {
        edicoesCarregadas = res.ok ? res.data : [];
        container.innerHTML = res.ok && res.data.length ? res.data.map(function (item) {
          return '<div class="card"><div class="card-body d-flex justify-content-between"><div><h5>' + escapeHtml(item.livro_titulo) + '</h5><p class="mb-1">Edição: ' + escapeHtml(item.numeroEdicao) + '</p><p class="mb-0 text-muted">' + escapeHtml(item.editora_nome || "Editora não informada") + ' - ' + escapeHtml(item.anoPublicacao || "") + '</p></div><div class="d-flex gap-2"><button class="btn btn-success btn-sm editar-edicao" data-id="' + item.id + '">Editar</button><button class="btn btn-danger btn-sm excluir-edicao" data-id="' + item.id + '">Excluir</button></div></div></div>';
        }).join("") : '<div class="alert alert-secondary">Nenhuma edição encontrada.</div>';
      });
    }

    $.getJSON(endpoint, { acao: "opcoes" }, function (res) {
      if (!res.ok) return;
      setOptions(document.querySelector("#livroCadastroEdicao"), res.data.livros, "id", "titulo");
      setOptions(document.querySelector("#editoraCadastroEdicao"), res.data.editoras, "id", "nome");
    });

    botaoSalvar.on("click", function () {
      if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
      }
      post(endpoint, {
        acao: edicaoEditandoId ? "editar" : "criar",
        id: edicaoEditandoId,
        livro_id: $("#livroCadastroEdicao").val(),
        editora_id: $("#editoraCadastroEdicao").val(),
        numeroEdicao: $("#numeroCadastroEdicao").val(),
        isbn: $("#isbnCadastroEdicao").val(),
        anoPublicacao: $("#anoPublicacaoCadastroEdicao").val()
      }).done(function (res) { toast(res.msg, res.ok); if (res.ok) { bootstrap.Modal.getInstance(document.querySelector("#cadastrarEdicao"))?.hide(); formulario.reset(); edicaoEditandoId = null; botaoSalvar.text("Cadastrar Edição"); listar(); } });
    });
    document.querySelector("#cadastrarEdicao").addEventListener("hidden.bs.modal", function () {
      edicaoEditandoId = null;
      formulario.reset();
      botaoSalvar.text("Cadastrar Edição");
    });
    $(container).on("click", ".excluir-edicao", function () {
      if (!confirm("Deseja excluir esta edição?")) return;
      post(endpoint, { acao: "excluir", id: $(this).data("id") }).done(function (res) { toast(res.msg, res.ok); if (res.ok) listar(); });
    });
    $(container).on("click", ".editar-edicao", function () {
      const id = $(this).data("id");
      const edicao = edicoesCarregadas.find(function (item) { return Number(item.id) === Number(id); });
      if (!edicao) return;
      edicaoEditandoId = edicao.id;
      $("#livroCadastroEdicao").val(edicao.livro_id);
      $("#editoraCadastroEdicao").val(edicao.editora_id || "");
      $("#numeroCadastroEdicao").val(edicao.numeroEdicao);
      $("#isbnCadastroEdicao").val(edicao.isbn || "");
      $("#anoPublicacaoCadastroEdicao").val(edicao.anoPublicacao || "");
      botaoSalvar.text("Salvar alterações");
      bootstrap.Modal.getOrCreateInstance(document.querySelector("#cadastrarEdicao")).show();
    });
    listar();
  }

  if (location.pathname.endsWith("/exemplares.php")) {
    const endpoint = base + "exemplares_crud_api.php";
    const container = document.querySelector("#respostas");
    const formulario = document.querySelector("#formularioCadastroExemplar");
    const botaoSalvar = $("#cadastrarExemplar .modal-footer .btn-primary");
    let exemplarEditandoId = null;
    let exemplaresCarregados = [];
    function listar() {
      $.getJSON(endpoint, { acao: "listar" }, function (res) {
        exemplaresCarregados = res.ok ? res.data : [];
        container.innerHTML = res.ok && res.data.length ? res.data.map(function (item) {
          return '<div class="card"><div class="card-body d-flex justify-content-between"><div><h5>' + escapeHtml(item.livro_titulo) + '</h5><p class="mb-1">Patrimônio: ' + escapeHtml(item.numeroPatrimono) + '</p><p class="mb-0 text-muted">Edição ' + escapeHtml(item.numeroEdicao) + ' - ' + escapeHtml(item.status) + '</p></div><div class="d-flex gap-2"><button class="btn btn-success btn-sm editar-exemplar" data-id="' + item.id + '">Editar</button><button class="btn btn-danger btn-sm excluir-exemplar" data-id="' + item.id + '">Excluir</button></div></div></div>';
        }).join("") : '<div class="alert alert-secondary">Nenhum exemplar encontrado.</div>';
      });
    }
    $.getJSON(endpoint, { acao: "opcoes" }, function (res) {
      if (!res.ok) return;
      setOptions(document.querySelector("#edicaoCadastroExemplar"), res.data.edicoes, "id", "descricao");
      setOptions(document.querySelector("#estanteCadastroExemplar"), res.data.estantes, "id", "identificacao");
    });
    botaoSalvar.on("click", function () {
      if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
      }
      post(endpoint, { acao: exemplarEditandoId ? "editar" : "criar", id: exemplarEditandoId, edicao_id: $("#edicaoCadastroExemplar").val(), estante_id: $("#estanteCadastroExemplar").val(), numeroPatrimono: $("#numeroPatrimonioCadastroExemplar").val(), status: $("#statusCadastroExemplar").val() }).done(function (res) { toast(res.msg, res.ok); if (res.ok) { bootstrap.Modal.getInstance(document.querySelector("#cadastrarExemplar"))?.hide(); formulario.reset(); exemplarEditandoId = null; botaoSalvar.text("Cadastrar Exemplar"); listar(); } });
    });
    document.querySelector("#cadastrarExemplar").addEventListener("hidden.bs.modal", function () {
      exemplarEditandoId = null;
      formulario.reset();
      botaoSalvar.text("Cadastrar Exemplar");
    });
    $(container).on("click", ".excluir-exemplar", function () {
      if (!confirm("Deseja excluir este exemplar?")) return;
      post(endpoint, { acao: "excluir", id: $(this).data("id") }).done(function (res) { toast(res.msg, res.ok); if (res.ok) listar(); });
    });
    $(container).on("click", ".editar-exemplar", function () {
      const id = $(this).data("id");
      const exemplar = exemplaresCarregados.find(function (item) { return Number(item.id) === Number(id); });
      if (!exemplar) return;
      exemplarEditandoId = exemplar.id;
      $("#edicaoCadastroExemplar").val(exemplar.edicao_id);
      $("#estanteCadastroExemplar").val(exemplar.estante_id || "");
      $("#numeroPatrimonioCadastroExemplar").val(exemplar.numeroPatrimono);
      $("#statusCadastroExemplar").val(exemplar.status);
      botaoSalvar.text("Salvar alterações");
      bootstrap.Modal.getOrCreateInstance(document.querySelector("#cadastrarExemplar")).show();
    });
    listar();
  }

  if (location.pathname.endsWith("/emprestimos.php")) {
    const endpoint = base + "emprestimos_api.php";
    const container = document.querySelector("#respostas");
    const formulario = document.querySelector("#formularioCadastroEmprestimo");
    const dataPrevistaInput = document.querySelector("#dataPrevistaCadastroEmprestimo");
    function dataLocal(date) {
      return [date.getFullYear(), String(date.getMonth() + 1).padStart(2, "0"), String(date.getDate()).padStart(2, "0")].join("-");
    }
    const hoje = new Date();
    const dataMinima = dataLocal(hoje);
    const prazoInicial = new Date(hoje);
    prazoInicial.setDate(prazoInicial.getDate() + 14);
    dataPrevistaInput.min = dataMinima;
    dataPrevistaInput.value = dataLocal(prazoInicial);

    function listar() {
      const busca = document.querySelector("#pesquisaEmprestimosDesktop").value ||
        document.querySelector("#pesquisaEmprestimosMobile").value;
      const status = document.querySelector("#statusPesquisaEmprestimosDesktop").value !== "todos"
        ? document.querySelector("#statusPesquisaEmprestimosDesktop").value
        : document.querySelector("#statusPesquisaEmprestimosMobile").value;
      $.getJSON(endpoint, { acao: "listar", q: busca, status: status }, function (res) {
        container.innerHTML = res.ok && res.data.length ? res.data.map(function (item) {
          return '<div class="card"><div class="card-body d-flex justify-content-between"><div><h5>' + escapeHtml(item.livro_titulo) + '</h5><p class="mb-1">' + escapeHtml(item.leitor_nome) + ' - patrimônio ' + escapeHtml(item.numeroPatrimono) + '</p><p class="mb-0 text-muted">Previsão: ' + escapeHtml(item.dataPrevistaDevolucao) + ' | Entrega: ' + escapeHtml(item.dataEntrega || "Em andamento") + '</p></div><div class="d-flex gap-2">' + (!item.dataEntrega ? '<button class="btn btn-primary btn-sm devolver-emprestimo" data-id="' + item.id + '">Devolver</button>' : "") + '<button class="btn btn-danger btn-sm excluir-emprestimo" data-id="' + item.id + '">Excluir</button></div></div></div>';
        }).join("") : '<div class="alert alert-secondary">Nenhum empréstimo encontrado.</div>';
      });
    }
    $.getJSON(endpoint, { acao: "opcoes" }, function (res) {
      if (!res.ok) return;
      const leitores = res.data.leitores.map(function (item) {
        return { id: item.id, nome: item.nome + (item.cpf ? " - CPF: " + item.cpf : "") };
      });
      setOptions(document.querySelector("#leitorCadastroEmprestimo"), leitores, "id", "nome");
      setOptions(document.querySelector("#exemplar1CadastroEmprestimo"), res.data.exemplares, "id", "descricao");
    });
    $("#cadastrarEmprestimo .modal-footer .btn-primary").on("click", function () {
      if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
      }
      post(endpoint, { acao: "criar", exemplar_id: $("#exemplar1CadastroEmprestimo").val(), leitor_id: $("#leitorCadastroEmprestimo").val(), dataEmprestimo: dataMinima, dataPrevistaDevolucao: dataPrevistaInput.value }).done(function (res) { toast(res.msg, res.ok); if (res.ok) { bootstrap.Modal.getInstance(document.querySelector("#cadastrarEmprestimo"))?.hide(); listar(); } });
    });
    $(container).on("click", ".devolver-emprestimo", function () {
      post(endpoint, { acao: "devolver", id: $(this).data("id"), dataEntrega: dataLocal(new Date()) }).done(function (res) { toast(res.msg, res.ok); if (res.ok) listar(); });
    });
    $(container).on("click", ".excluir-emprestimo", function () {
      if (!confirm("Deseja excluir este empréstimo?")) return;
      post(endpoint, { acao: "excluir", id: $(this).data("id") }).done(function (res) { toast(res.msg, res.ok); if (res.ok) listar(); });
    });
    $("#pesquisaEmprestimosDesktop, #pesquisaEmprestimosMobile").on("input", function () {
      const outroCampo = this.id === "pesquisaEmprestimosDesktop"
        ? document.querySelector("#pesquisaEmprestimosMobile")
        : document.querySelector("#pesquisaEmprestimosDesktop");
      outroCampo.value = this.value;
      listar();
    });
    $("#statusPesquisaEmprestimosDesktop, #statusPesquisaEmprestimosMobile").on("change", function () {
      const status = this.value;
      $("#statusPesquisaEmprestimosDesktop, #statusPesquisaEmprestimosMobile").val(status);
      listar();
    });
    $("#lupaEmprestimoDesktop, #lupaEmprestimoMobile").on("click", listar);
    listar();
  }
});