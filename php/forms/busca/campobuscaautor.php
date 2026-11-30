<?php

 session_start();

include_once "../../bdphp/conecta_bd.php" ;
include_once "../../funcoes/funcoes.php" ;

sleep(5);

if($_SERVER["REQUEST_METHOD"] !== "POST"){

   responder(true,"Falha ao tentar fazer a requisição!","notificacaoErrorAutor");

}


$nomeAutor = isset($_POST["pesquisaAutores"]) ? trim($_POST["pesquisaAutores"]) : null; //Se exite remove os espaços laterais, senão é null


//Validação do campo de busca por Autor
if(empty($nomeAutor)) {
     responder(true,"Nome do Autor é obrigatório!","notificacaoErrorAutor");
}else{
   
    if(mb_strlen($nomeAutor,"UTF-8") < 2 || mb_strlen($nomeAutor,"UTF-8") > 100) {
      responder(true,"Tamanho de caracteres inválido!","notificacaoErrorAutor");
    }

    if(!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/u",$nomeAutor)){
      responder(true,"Caracteres inválidos!","notificacaoErrorAutor");
    }
}


// Consulta SQL
   $sql = "SELECT id, autor, nacionalidade, descricao FROM autor WHERE autor LIKE ?";

   $stmt = mysqli_prepare($conexao, $sql);  // Prepara uma instrução SQL para execução

  //Validação da preparação
      if(!$stmt){
          responder(true,"Falha ao preparar a consulta","notificacaoErrorAutor");
      }

  $termodeBusca = "%" . $nomeAutor . "%";
         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 

  //Vinculação dos ? à suas várriaveis
   mysqli_stmt_bind_param($stmt,"s",$termodeBusca);  //  Vincula variáveis a uma instrução preparada como parâmetros

   $consulta = mysqli_stmt_execute($stmt);  // Executa uma declaração preparada

  //Verifica se  fez a consulta
  if($consulta){

     $autores = mysqli_stmt_get_result($stmt); // Pega o resultado da consulta já que $Consulta só é bool

     $resp = "";


     //Preparação das Finchas e Enviso
     if(mysqli_num_rows($autores) > 0){

        while($tupla = mysqli_fetch_assoc($autores)){


              $id = (int) $tupla["id"];
              
              $idcriptografado = criptografar($id);
              $nome = validarDadosGeral($tupla["autor"]);
              $nacionalidade = validarDadosGeral($tupla["nacionalidade"]);
              $descricao = validarDadosGeral($tupla["descricao"]);

              //Adiciona uma hífen nas variáveis opcionais para indicar que não forma infromadas
             if (empty($nacionalidade) || $nacionalidade == null) {
                 $nacionalidade = "-";
             }

             if (empty($descricao) || $descricao == null) {
                 $descricao = "-";
             }

              $informacao = "informacaoAutor" . (string)$idcriptografado;
              $nomeCardinfo = "nomeAutorInfo" . (string)$idcriptografado;
              $nacionalidadeCardinfo = "nacionalidadeAutorInfo" . (string)$idcriptografado;
              $descricaoCardinfo = "descricaoAutorInfo" . (string)$idcriptografado;

              $exclusao = "exclusaoAutor" . (string)$idcriptografado;
              $nomeCardExclusao = "nomeAutorExclusao" . (string)$idcriptografado;
              $nacionalidadeCardExclusao = "nacionalidadeAutorExclusao" . (string)$idcriptografado;
              $descricaoCardExclusao = "descricaoAutorExclusao" . (string)$idcriptografado;
              

              $btnFecharInformacao = "btnFecharInformacaoAutor".(string)$idcriptografado;
              $btnSalvarAlteracoes = "btnSalvarAlteracoesAutor".(string)$idcriptografado;
              $btnExluirAutor = "btnExcluirAutor". (string)$idcriptografado;

              $edicao = "edicaoAutor" . (string)$idcriptografado;
              $formularioEdicao = "formularioEdicaoAutor" . (string)$idcriptografado;
              $nomeformedicao = "nomeAutorEdicao" . (string)$idcriptografado;
              $nacionalidadeformedicao = "nacionalidadeAutorEdicao" . (string)$idcriptografado;
              $descricaoformedicao = "descricaoAutorEdicao" . (string)$idcriptografado;

              $resultadoPesquisa = "resultadoPesquisaAutor" . (string)$idcriptografado;

              $resultadoPesquisaNome = "nomeAutorCard" . (string)$idcriptografado;
              $resultadoPesquisaNacionalidade = "nacionalidadeAutorCard" . (string)$idcriptografado;

      $resp .= "
             <!--Janelas-->

             <!--Janela que exibe as informações-->
              <div class='modal informacoes' tabindex='-1' id= '$informacao'>
               <div class='modal-dialog'>
                <div class='modal-content'>
                 <div class='modal-header'>
                 <h5 class='modal-title'>Informações</h5>
                 <button
                 type='button'
                 class='btn-close'
                 data-bs-dismiss='modal'
                 aria-label='Close'
                 ></button>
                </div>
            <div class='modal-body d-flex flex-column gap-2'>
              <p class='mb-0 text-muted text-break' id='$nomeCardinfo'><strong>Nome:</strong>$nome</p>

              <p class='mb-0 text-muted text-break' id='$nacionalidadeCardinfo'>
                <strong>Nacionalidade:</strong> $nacionalidade
              </p>

              <p class='mb-0 text-muted text-break' id='$descricaoCardinfo'>
                <strong>Descrição:</strong> 
                  $descricao
              </p>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
                id='$btnFecharInformacao'
              >
                Fechar
              </button>
            </div>
          </div>
        </div>
      </div>

      <!--Janela de confirmação de exclusão-->
      <div class='modal exclusoes' tabindex='-1' id='$exclusao'>
        <div class='modal-dialog'>
          <div class='modal-content'>
            <div class='modal-header'>
              <h5 class='modal-title'>Excluindo...</h5>
              <button
                type='button'
                class='btn-close'
                data-bs-dismiss='modal'
                aria-label='Close'
              ></button>
            </div>
            <div class='modal-body d-flex flex-column gap-2'>
            
              <input type='hidden' name='idExclusaoAutor' value= '$idcriptografado'>

              <p class='mb-0 text-muted text-break' id='$nomeCardExclusao'><strong>Nome:</strong>'$nome'</p>

              <p class='mb-0 text-muted text-break' id='$nacionalidadeCardExclusao'>
                <strong>Nacionalidade:</strong> '$nacionalidade'
              </p>

              <p class='mb-0 text-muted text-break' id='$descricaoCardExclusao'>
                <strong>Descrição:</strong> 
                 '$descricao'
              </p>

              <h4>Você realmente deseja excluir este Autor?</h4>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
              >
                Cancelar
              </button>
              <button type='button' class='btn btn-primary btnExcluirAutor' id='$btnExluirAutor'>Excluir</button>
            </div>
          </div>
        </div>
      </div>

      <!--Janela de edição-->
      <div class='modal edicoes' tabindex='-1' id='$edicao'>
        <div class='modal-dialog'>
          <div class='modal-content'>
            <div class='modal-header'>
              <h5 class='modal-title'>Editando..</h5>
              <button
                type='button'
                class='btn-close'
                data-bs-dismiss='modal'
                aria-label='Close'
              ></button>
            </div>
            <div class='modal-body'>
              <form
                action='#'
                target='_self'
                method='POST'
                id='$formularioEdicao'
              >
                <div class='row g-3'>
                  <div class='col-10 d-flex flex-column gap-2'>
                    <label for='nomeEdicaoAutor' class='form-label'
                      >Nome:</label
                    >
                    <input
                      type='text'
                      class='form-control'
                      id='$nomeformedicao'
                      value = '$nome'
                      name='nomeEdicaoAutor'
                      required
                    />
                     <span id='notificacaoErrorEdicaoNomeAutor$idcriptografado' class='text-danger notificacoesErrorAutor'></span>
                  </div>
                  <div class='col-8 d-flex flex-column gap-2 '>
                    <label for='$nacionalidadeformedicao' class='form-label'
                      >Nacionalidade:</label
                    >
                    <input
                      type='text'
                      class='form-control'
                      id='$nacionalidadeformedicao'
                      value = '$nacionalidade'
                      name='nacionalidadeEdicaoAutor'
                      required
                    />
                    <span id='notificacaoErrorEdicaoNacionalidadeAutor$idcriptografado' class='text-danger notificacoesErrorAutor'></span>
                  </div>
                  <div class='col-12  d-flex gap-2 flex-column'>
                    <label for='$descricaoformedicao' class='form-label'
                      >Descrição:</label
                  >
                    <textarea
                      id='$descricaoformedicao'
                      name='descricaoEdicaoAutor'
                      rows='6'
                      cols='6'
                    >$descricao</textarea>
                    <span id='notificacaoErrorEdicaoIdAutor$idcriptografado' class='text-danger notificacoesErrorAutor'></span>
                  </div>
                  <span id='notificacaoErrorEdicaoDescricaoAutor$idcriptografado' class='text-danger notificacoesErrorAutor'></span>
                  <input type='hidden' value='$idcriptografado' name='idEdicaoAutor'>
                </div>
              </form>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
              >
                Cancelar
              </button>
              <button type='button' class='btn btn-primary btnSalvarAlteracoesAutor' id='$btnSalvarAlteracoes'>
                Salvar Alterações
              </button>
            </div>
          </div>
        </div>
      </div>

      <!--Resultados da Pesquisa-->
      <div class='row justify-content-center ms-5' id='$resultadoPesquisa'>
        <div class='col-md-8 mt-3'>
          <div class='card shadow-sm'>
            <div
              class='card-body'
              data-bs-toggle='modal'
              data-bs-target='#$informacao'
            >
              <div class='border rounded p-3 mb-3'>
                <div
                  class='d-flex flex-column flex-md-row align-items-center justify-content-between gap-3'
                >
                  <!-- Informações -->
                  <div class='flex-grow-1 d'>
                    <h5 class='mb-1' id='$resultadoPesquisaNome'>$nome</h5>

                     <p class='mb-0 text-muted'>
                      <strong>Nacionalidade: </strong>
                       <span id='$resultadoPesquisaNacionalidade'>$nacionalidade</span>
                    </p>

                </div>

                  <!--Botões-->
                  <div class='d-flex flex-nowrap gap-2'>
                    <div
                      class='btn btn-success'
                      data-bs-toggle='modal'
                      data-bs-target='#$edicao'
                      data-stop-propagation
                    >
                      <i>
                        <svg
                          xmlns='http://www.w3.org/2000/svg'
                          width='2em'
                          height=''2em'
                          viewBox='0 0 24 24'
                        >
                          <path d='M0 0h24v24H0z' fill='none' />
                          <path
                            fill='currentColor'
                            d='m19.71 8.04l-2.34 2.33l-3.75-3.75l2.34-2.33c.39-.39 1.04-.39 1.41 0l2.34 2.34c.39.37.39 1.02 0 1.41M3 17.25L13.06 7.18l3.75 3.75L6.75 21H3zM16.62 5.04l-1.54 1.54l2.34 2.34l1.54-1.54zM15.36 11L13 8.64l-9 9.02V20h2.34z'
                          />
                        </svg>
                      </i>
                    </div>

                    <div
                      class='btn btn-primary'
                      data-bs-toggle='modal'
                      data-bs-target='#$exclusao'
                      data-stop-propagation
                    >
                      <i>
                        <svg
                          xmlns='http://www.w3.org/2000/svg'
                          width='2em'
                          height='2em'
                          viewBox='0 0 24 24'
                        >
                          <path d='M0 0h24v24H0z' fill='none' />
                          <path
                            fill='none'
                            stroke='currentColor'
                            stroke-linecap='round'
                            stroke-linejoin='round'
                            stroke-width='2'
                            d='M4 7h16m-10 4v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3'
                          />
                        </svg>
                      </i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> 
        </div>
      </div>";

       }

       responder(false,$resp,"respostas");

         
     }else{

      $resp = "
      <div class='row justify-content-center ms-5'>
        <div class='col-md-8 mt-3'>
          <div class='card shadow-sm'>
           <div  class='card shadow-sm'>
             <div class='card-body'id='nadaencontrado'>
               <div class='border rounded p-3 mb-3'>
                 <div class='d-flex flex-column flex-md-row align-items-center justify-content-between gap-3'>
                   <!-- Informações -->
                   <p>Nenhum autor encontrado</p>
                 </div>
               </div>
             </div>
           </div>
          </div>
         </div>
        </div>
      </div>
    ";

      
      responder(false,$resp,"resposta");

    }

    //Termina consulta e encerra o estado de preparação
    mysqli_stmt_close($stmt);  //  Fecha uma declaração preparada
    mysqli_close($conexao);
     
  }else{
    mysqli_close($conexao);
    responder(true,"Não foi possível consultarmos nosso banco de dados!","notificacaoErrorAutor");
  }

   

?>