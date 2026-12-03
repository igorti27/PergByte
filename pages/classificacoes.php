<?php 
  include_once("global/header.php");
  include_once("global/menu.php");
?>

  <div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-5 d-flex">
     <div class="container d-flex flex-column py-5">
      <!--Barra de Pesquisa-->
      <div class="row justify-content-around mb-4 mt-5 ms-5">
        <div class="col-md-8">
          <div class="mb-3 d-flex flex-row gap-2">
            <button type="button" class="input-group-text lupa" id="lupaClassificacao">
              <i class="fas fa-search">
                 <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                 </svg>
              </i>
            </button>
            <input
              type="text"
              class="form-control barraPesquisaGerenciamento"
              placeholder="Classificação..."
              id="pesquisaClassificacoes"
              name="pesquisaClassificacoes"
            />

            <button type="button" class="btn btn-warning fs-4 px-3"  data-bs-toggle="modal"
            data-bs-target="#cadastrarClassificacao" id="adicionarClassificacao">
              <i
                ><svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="0.7em"
                  height="0.7em"
                  viewBox="0 0 24 24"
                >
                  <path d="M0 0h24v24H0z" fill="none" />
                  <path
                    fill="currentColor"
                    fill-rule="evenodd"
                    d="M12 3.5A1.5 1.5 0 0 1 13.5 5v5.5H19a1.5 1.5 0 0 1 0 3h-5.5V19a1.5 1.5 0 0 1-3 0v-5.5H5a1.5 1.5 0 0 1 0-3h5.5V5A1.5 1.5 0 0 1 12 3.5"
                    clip-rule="evenodd"
                  />
                  </svg
              ></i>
            </button>
          </div>
        </div>
      </div>

      <div class="spinner-border text-secondary mt-5 d-none" role="status" id="spinner" style="margin-left:50%"></div>


      <div id="respostas" class="d-flex flex-column gap-3 w-100">
           
            
        
            
      </div>

     

     <div class="modal" tabindex="-1" id="cadastrarClassificacao">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Editando...</h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <div class="modal-body">
              <form
                action="#"
                target="_self"
                method="post"
                id="formularioCadastroClassificacao"
              >
               <div class="row g-3">
                 <div class="col-7 d-flex flex-column gap-2">
                    <label for="numeroCadastroClassificacao" class="form-label">Num. Classificação:</label>
                    <input type="text" class="form-control" id="codigoCDDCadastroClassificacao" name="numeroCadastroClassificacao">
                    <span id="notificacaoErrorcodigoCDDClassificacao" class="text-danger notificacoesErrorClassificacao"></span>

                  </div>
                  <div class="col-12 d-flex flex-column gap-2">
                    <label for="nomeCadastroClassificacao" class="form-label">Nome:</label>
                    <input type="text" class="form-control" id="nomeCadastroClassificacao" name="nomeCadastroClassificacao">
                    <span id="notificacaoErrorNomeClassificacao" class="text-danger notificacoesErrorClassificacao"></span>

                  </div>
                   <div class="col-12 d-flex flex-column gap-2">
                    <label for="descricaoCadastroClassificacao" class="form-label">Descricao:</label>
                    <textarea id="descricaoCadastroClassificacao" name="cadastroDescricaoClassificacao" rows="7" cols="7"></textarea>
                    <span id="notificacaoErrorDescricaoCadastroClassificacao" class="text-danger notificacoesErrorClassificacao"></span>

                  </div>
               </div>
              </form>
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-danger"
                data-bs-dismiss="modal"
              >
                Cancelar
              </button>
              <button type="button" class="btn btn-primary" id="btnCadastroClassificacao">
                Cadastrar Classificação
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
    </main>
     
  </div>

<?php 
  include_once("global/footer.php");
?>