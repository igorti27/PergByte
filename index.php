<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PergByte</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="css/index.css" />
  </head>
  <body>
    <main class="pagina">
      <section class="lateral">
        <div class="logo">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 512 512"
            width="48"
            height="48"
            fill="none"
            id="logoPergbyte"
          >
            <!-- Coroa esquerda -->
            <path
              d="M120 350
             C80 310 70 250 90 200
             C110 150 140 120 180 100"
              stroke="#3A5F0B"
              stroke-width="12"
              stroke-linecap="round"
            />

            <path
              d="M115 310 l-20 -10
             M105 270 l-22 -6
             M110 230 l-20 8
             M130 190 l-16 15
             M155 150 l-10 20"
              stroke="#3A5F0B"
              stroke-width="10"
              stroke-linecap="round"
            />

            <!-- Coroa direita -->
            <path
              d="M392 350
             C432 310 442 250 422 200
             C402 150 372 120 332 100"
              stroke="#3A5F0B"
              stroke-width="12"
              stroke-linecap="round"
            />

            <path
              d="M397 310 l20 -10
             M407 270 l22 -6
             M402 230 l20 8
             M382 190 l16 15
             M357 150 l10 20"
              stroke="#3A5F0B"
              stroke-width="10"
              stroke-linecap="round"
            />

            <!-- Livro -->
            <path
              d="M150 180
             Q200 160 256 180
             L256 330
             Q200 310 150 330 Z"
              fill="#0B2545"
            />

            <path
              d="M362 180
             Q312 160 256 180
             L256 330
             Q312 310 362 330 Z"
              fill="#0B2545"
            />

            <!-- Páginas -->
            <path
              d="M165 190
             Q205 175 256 190
             L256 315
             Q205 300 165 315 Z"
              fill="#F8F5F0"
            />

            <path
              d="M347 190
             Q307 175 256 190
             L256 315
             Q307 300 347 315 Z"
              fill="#F8F5F0"
            />

            <!-- Marcador -->
            <rect x="246" y="175" width="20" height="110" fill="#C9A227" />

            <path
              d="M246 285
             L256 315
             L266 285"
              fill="#C9A227"
            />
          </svg>
          PergByte
        </div>
        <div class="apresentacao">
          <p class="tag">SISTEMA DA BIBLIOTECA</p>

          <h1>
            Consulte e<br />
            organize seus<br />
            empréstimos.
          </h1>

          <p class="descricao">
            Entre para visualizar os livros emprestados, renovar prazos e
            solicitar novos agendamentos.
          </p>

          <ul class="vantagens">
            <li>Consulta de empréstimos atuais</li>
            <li>Renovação de prazo</li>
            <li>Agendamento de retirada</li>
          </ul>
        </div>
      </section>

      <section class="area-formulario">
        <div class="caixa">
          <div class="abas">
            <button
              class="aba ativa"
              type="button"
              onclick="trocarFormulario('login', this)"
            >
              Entrar
            </button>

            <button
              class="aba"
              type="button"
              onclick="trocarFormulario('cadastro', this)"
            >
              Cadastrar
            </button>

            <button
              class="aba"
              type="button"
              onclick="trocarFormulario('recuperacao', this)"
            >
              Esqueci a senha
            </button>
          </div>

          <section id="login" class="formulario ativo">
            <div class="titulo">
              <h2>Acessar o sistema</h2>
              <p>Use uma conta cadastrada para entrar.</p>
            </div>

            <form action="php/auth.php" method="POST" onsubmit="entrar(event)">
              <label>
                E-mail

                <input
                  name="email"
                  type="email"
                  placeholder="seuemail@exemplo.com"
                  autocomplete="email"
                  required
                />
              </label>

              <label>
                Senha

                <input
                  name="senha"
                  type="password"
                  placeholder="Digite sua senha"
                  minlength="6"
                  autocomplete="current-password"
                  required
                />
              </label>

              <button class="principal" type="submit">Entrar</button>
            </form>
          </section>

          <section id="cadastro" class="formulario">
            <div class="titulo">
              <h2>Criar conta</h2>
              <p>Cadastre seus dados para acessar o sistema.</p>
            </div>

            <form action="php/auth.php" method="POST" onsubmit="cadastrar(event)">
              <label>
                Nome completo

                <input
                  name="nome"
                  type="text"
                  placeholder="Seu nome completo"
                  required
                />
              </label>

              <label>
                E-mail

                <input
                  name="email"
                  type="email"
                  placeholder="seuemail@exemplo.com"
                  autocomplete="email"
                  required
                />
              </label>

              <label>
                Senha

                <input
                  name="senha"
                  type="password"
                  placeholder="6 a 10 caracteres (ex.: Teste@1)"
                  minlength="6"
                  maxlength="10"
                  autocomplete="new-password"
                  required
                />
              </label>

              <label>
                Confirmar senha

                <input
                  name="confirmacao"
                  type="password"
                  placeholder="Digite a senha novamente"
                  minlength="6"
                  maxlength="10"
                  autocomplete="new-password"
                  required
                />
              </label>

              <button class="principal" type="submit">Cadastrar</button>
            </form>
          </section>

          <section id="recuperacao" class="formulario">
            <div class="titulo">
              <h2>Alterar senha</h2>
              <p>Informe seu e-mail e escolha uma nova senha.</p>
            </div>

            <form action="php/auth.php" method="POST" onsubmit="alterarSenha(event)">
              <label>
                E-mail cadastrado

                <input
                  name="email"
                  type="email"
                  placeholder="seuemail@exemplo.com"
                  autocomplete="email"
                  required
                />
              </label>

              <label>
                Nova senha

                <input
                  name="senha"
                  type="password"
                  placeholder="6 a 10 caracteres (ex.: Teste@1)"
                  minlength="6"
                  maxlength="10"
                  autocomplete="new-password"
                  required
                />
              </label>

              <label>
                Confirmar nova senha

                <input
                  name="confirmacao"
                  type="password"
                  placeholder="Digite a nova senha novamente"
                  minlength="6"
                  maxlength="10"
                  autocomplete="new-password"
                  required
                />
              </label>

              <button class="principal" type="submit">Alterar senha</button>
            </form>
          </section>

          <p id="mensagem"></p>
        </div>
      </section>
    </main>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
      crossorigin="anonymous"
    ></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/login.js"></script>
  </body>
</html>
