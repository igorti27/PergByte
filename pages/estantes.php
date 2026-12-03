<?php 
   include_once("global/header.php");
   include_once("global/menu.php");
?>

 <div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-5 d-flex">
      <div class="container py-5">
        <!--Barra de Pesquisa-->
         <div class="row justify-content-center mb-4 mt-5 ms-5">
           <div class="col-md-8">
             <div class="mb-3 d-flex flex-row gap-2">
               <button type="button" class="input-group-text lupa" id="lupaEstante">
                 <i class="fas fa-search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                     <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                    </svg>
                 </i>
                </button>
               <input
                type="text"
                class="form-control barraPesquisaGerenciamento"
                id="pesquisaEstantes"
                name="pesquisaEstantes"
                placeholder="Estante..."
               />

            <button
              class="btn btn-warning fs-4 px-3"
              data-bs-toggle="modal"
              data-bs-target="#cadastrarEstante"
              id="adicionarEstante"
              type="button"
            >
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
                  /></svg
              ></i>
            </button>
          </div>
        </div>
      </div>

      <div class="spinner-border text-secondary mt-5 d-none" role="status" id="spinner" style="margin-left:50%"></div>


      <div id="respostas" class="d-flex flex-column gap-3 w-100">
           
            
       
      </div>


       <!--Janela de cadastro-->
      <div class="modal" tabindex="-1" id="cadastrarEstante">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Cadastrando..</h5>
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
                id="formularioCadastroEstante"
              >
                <div class="row g-3">
                  <div class="col-6 d-flex flex-column gap-2">
                    <label for="identificacaoCadastroEstante" class="form-label"
                      >Identificação:</label
                    >
                    <input
                      type="text"
                      class="form-control"
                      id="identificacaoCadastroEstante"
                      name="identificacaoCadastroEstante"
                    />
                   <span id="notificacaoErrorIdentificacaoEstante" class="text-danger"></span>
                  </div>
                  <div class="col-12 d-flex flex-column gap-2">
                    <label for="localizacaoCadastroEstante" class="form-label"
                      >Localização:</label
                    >
                    <input
                      type="text"
                      class="form-control"
                      id="localizacaoCadastroEstante"
                      name="localizacaoCadastroEstante"
                    />
                    <span id="notificacaoErrorLocalizacaoEstante" class="text-danger"></span>

                  </div>
                  <div class="col-10 d-flex flex-column gap-2">
                    <label for="secaoCadastroEstante" class="form-label"
                      >Seção:</label
                    >
                    <select
                      id="secaoCadastroEstante"
                      name="secaoCadastroEstante"
                    >
                      <?php 

                       include_once "../php/bdphp/conecta_bd.php";
                       include_once "../php/funcoes/funcoes.php";
                      
                       $opcoes = "";

                       $sqlOpcoes = "SELECT id, nome FROM secao";

                       $stmt = mysqli_prepare($conexao, $sqlOpcoes);

      if(!$stmt){
         
          echo "<option value='' selected disabled>Nenhuma opção disponível</option>";
      }

     $preparacao = mysqli_stmt_execute($stmt);

     if($preparacao){

        $resultado = mysqli_stmt_get_result($stmt);

            if(mysqli_num_rows($resultado) > 0){

              while($tupla = mysqli_fetch_assoc($resultado)){

                $id = criptografar($tupla["id"]);
                $nome = $tupla["nome"];

                $opcoes .= "<option value='$id'>$nome</option>";

              }

              echo $opcoes;

           }else{
              echo "<option value='' selected disabled>Nenhuma opção disponível</option>";
           }
    }else{
              echo "<option value='' selected disabled>Nenhuma opção disponível</option>";
    }
                      
                  ?>
                    </select>

                  <span id="notificacaoErrorSecaoEstante" class="text-danger"></span>

                  </div>
                  <div class="col-12 d-flex flex-column gap-2">
                    <label
                      for="descricaoCadastroEstante"
                      class="form-label"
                      >Descrição:</label
                    >
                    <textarea
                      id="descricaoCadastroEstante"
                      name="descricaoCadastroEstante"
                      rows="7"
                      cols="7"
                    ></textarea>

                   <span id="notificacaoErrorDescricaoEstante" class="text-danger"></span>
              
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
              <button type="button" class="btn btn-primary" id="btnCadastroEstante">
                Cadastrar Estante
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