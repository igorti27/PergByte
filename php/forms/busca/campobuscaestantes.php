<?php

 session_start();

include_once "../../bdphp/conecta_bd.php" ;
include_once "../../funcoes/funcoes.php" ;

sleep(5);

if($_SERVER["REQUEST_METHOD"] !== "POST"){

   responder(true,"Falha ao tentar fazer a requisição!","notificacaoErrorEstante");

}


$identificacaoEstante = isset($_POST["pesquisaEstantes"]) ? trim($_POST["pesquisaEstantes"]) : null; //Se exite remove os espaços laterais, senão é null


//Validação do campo de busca por Estantes
if(empty($identificacaoEstante)) {
     responder(true,"Identificação da Estante é obrigatória!","notificacaoErrorEstante");
}else{
   
    if(mb_strlen($identificacaoEstante,"UTF-8") < 2 || mb_strlen($identificacaoEstante,"UTF-8") > 100) {
      responder(true,"Tamanho de caracteres inválido!","notificacaoErrorEstante");
    }

    if(!preg_match("/^[a-zA-Z0-9À-ÿ'&.() \-]+$/u",$identificacaoEstante)){
      responder(true,"Caracteres inválidos!","notificacaoErrorEstante");
    }
}


// Consulta SQL
   $sql = "SELECT estante.id, identificacao, localizacao, observacoes, secao.nome AS secao FROM estante INNER JOIN secao ON(secao.id = secao_id) WHERE identificacao LIKE ?";

   $stmt = mysqli_prepare($conexao, $sql);  // Prepara uma instrução SQL para execução

  //Validação da preparação
      if(!$stmt){
          responder(true,"Falha ao preparar a consulta","notificacaoErrorEstante");
      }

  $termodeBusca = "%" . $identificacaoEstante . "%"; 
         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 

  //Vinculação dos ? à suas várriaveis
   mysqli_stmt_bind_param($stmt,"s",$termodeBusca);  //  Vincula variáveis a uma instrução preparada como parâmetros

   $consulta = mysqli_stmt_execute($stmt);  // Executa uma declaração preparada

  //Verifica se  fez a consulta
  if($consulta){

     $estantes = mysqli_stmt_get_result($stmt); // Pega o resultado da consulta já que $Consulta só é bool

     $resp = "";


     //Preparação das Finchas e Enviso
     if(mysqli_num_rows($estantes) > 0){

        $listarOpcoesSecao = opcoesSecao($conexao,"Estante");

        while($tupla = mysqli_fetch_assoc($estantes)){


              $id = (int) $tupla["id"];    
              $idcriptografado = criptografar($id);

              $identificacao = validarDadosGeral($tupla["identificacao"]);
              $localizacao = validarDadosGeral($tupla["localizacao"]);
              $observacoes = validarDadosGeral($tupla["observacoes"]);
              $secao = validarDadosGeral($tupla["secao"]);

              //Adiciona uma hífen nas variáveis opcionais para indicar que não forma infromadas
             if (empty($observacoes) || $observacoes == null) {
                 $observacoes = "-";
             }


              $informacao = "informacaoEstante" . (string)$idcriptografado;
              
              $identificacaoCardinfo = "identificacaoEstanteInfo" . (string)$idcriptografado;
              $observacoesCardinfo = "observacaoEstanteInfo" . (string)$idcriptografado;
              $localizacaoCardinfo = "localizacaoEstanteInfo" . (string)$idcriptografado;
              $secaoCardinfo = "secaoEstanteInfo" . (string)$idcriptografado;

              $exclusao = "exclusaoEstante" . (string)$idcriptografado;
              $identificacaoCardExclusao = "identificacaoEstanteExclusao" . (string)$idcriptografado;
              $observacoesCardExclusao = "observacaoEstanteExclusao" . (string)$idcriptografado;
              $localizacaoCardExclusao = "localizacaoEstanteExclusao" . (string)$idcriptografado;
              $secaoCardExclusao = "secaoEstanteExclusao" . (string)$idcriptografado;

              $btnFecharInformacao = "btnFecharInformacaoEstante".(string)$idcriptografado;
              $btnSalvarAlteracoes = "btnSalvarAlteracoesEstantes".(string)$idcriptografado;
              $btnExluirEstante = "btnExcluirEstante". (string)$idcriptografado;

              $edicao = "edicaoEstantes" . (string)$idcriptografado;
              $formularioEdicao = "formularioEdicaoEstante" . (string)$idcriptografado;
              $identificacaoformedicao = "identificacaoEstanteEdicao" . (string)$idcriptografado;
              $observacoesformedicao = "observacaoEstanteEdicao" . (string)$idcriptografado;
              $localizacaoformedicao = "localizacaoEstanteEdicao" . (string)$idcriptografado;
              $secaoformedicao = "secaoEstanteEdicao" . (string)$idcriptografado;

              $resultadoPesquisa = "resultadoPesquisaEstante" . (string)$idcriptografado;

              $resultadoPesquisaidentificacao = "identificacaoEstanteCard" . (string)$idcriptografado;
              $resultadoPesquisalocalizacao = "localizacaoEstanteCard" . (string)$idcriptografado;

      $resp .= "
           
       <!--Janela que exibe as informações-->
      <div class='modal' tabindex='-1' id='$informacao'>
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
              <p class='mb-0 text-muted text-break' id='$identificacaoCardinfo'><strong>Estante:</strong>$identificacao</p>

              <p class='mb-0 text-muted text-break' id='$secaoCardInfo'><strong>Seção:</strong>$secao</p>

              
              <p class='mb-0 text-muted text-break' id='$observacoesCardinfo'>
                <strong>Localização:</strong> $localizacao
              </p>

              <p class='mb-0 text-muted text-break'>
                <strong>Observações:</strong> $observacoes
              </p>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-secondary'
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
      <div class='modal' tabindex='-1' id='$exclusao'>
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

               
             <input type='hidden' name='idExclusaoEstante' value= '$idcriptografado'>


              <p class='mb-0 text-muted text-break' id='$identificacaoCardExclusao'><strong>Estante:</strong>$identificacao</p>

              <p class='mb-0 text-muted text-break' id='$secaoCardExclusao'><strong>Seção:</strong>$secao</p>

              
              <p class='mb-0 text-muted text-break' id='$observacoesCardExclusao'>
                <strong>Localização:</strong> $localizacao
              </p>

              <p class='mb-0 text-muted text-break'>
                <strong>Observações:</strong> $observacoes
              </p>

              <h5>Você realmente deseja excluir esta Estante ?</h5>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
              >
                Cancelar
              </button>
              <button type='button' class='btn btn-primary btnExcluirEstante' id='$btnExluirEstantes'>Excluir</button>
            </div>
          </div>
        </div>
      </div>

       <!--Janela de edição-->
      <div class='modal' tabindex='-1' id='$edicao'>
        <div class='modal-dialog'>
          <div class='modal-content'>
            <div class='modal-header'>
              <h5 class='modal-title'>Cadastrando..</h5>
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
                method='post'
                id='formularioEdicaoEstante'
              >
                <div class='row g-3'>
                  <div class='col-6 d-flex flex-column gap-2'>
                    <label for='identificacaoEdicaoEstante' class='form-label'
                      >Identificação:</label
                    >
                    <input
                      type='text'
                      class='form-control'
                      id='identificacaoEdicaoEstante'
                      name='identificacaoEdicaoEstante'
                      value='$identificacao'
                      required
                    />
                  <span id='notificacaoErrorEdicaoIdentificacaoEstante$idcriptografado' class='text-danger notificacoesErrorEstante'></span>
                  </div>
                  <div class='col-12 d-flex flex-column gap-2'>
                    <label for='localizacaoEdicaoEstante' class='form-label'
                      >Localização:</label
                    >
                    <input
                      type='text'
                      class='form-control'
                      id='localizacaoEdicaoEstante'
                      name='localizacaoEdicaoEstante'
                      value='$localizacao'
                    />
                  <span id='notificacaoErrorEdicaoLocalizacaoEstante$idcriptografado' class='text-danger notificacoesErrorEstante'></span>
                  </div>
                  <div class='col-12 d-flex flex-column gap-2'>
                    <label for='secaoEdicaoEstante' class='form-label'
                      >Seção:</label
                    >
                    <select id='secaoEdicaoEstante' name='secaoEdicaoEstante'>

                       $listarOpcoesSecao
                        
                    </select>
                  <span id='notificacaoErrorEdicaoSecaoEstante$idcriptografado' class='text-danger notificacoesErrorEstante'></span>
                  </div>
                  <div class='col-12 d-flex flex-column gap-2'>
                    <label for='secaolocalizacaoEstanteEdicao' class='form-label'
                      >Observações:</label
                    >
                    <textarea
                      id='$observacoesformedicao'
                      name='observacaoEstanteEdicao'
                      rows='7'
                      cols='7'
                    >$observacoes</textarea>
                  

                  <span id='notificacaoErrorEdicaoObservacaoEstante$idcriptografado' class='text-danger notificacoesErrorEstante'></span>
                  <span id='notificacaoErrorEdicaoIdEstante$idcriptografado' class='text-danger notificacoesErrorEstante'></span>
                  <input type='hidden' value='$idcriptografado' name='idEdicaoEstante'>
                  </div>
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
              <button type='button' class='btn btn-primary btnSalvarAlteracoesEstantes' id='$btnSalvarAlteracoes'>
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
              id='resultadoPesquisa'
              data-bs-toggle='modal'
              data-bs-target='#$informacao'
            >
              <div class='border rounded p-3 mb-3'>
                <div
                  class='d-flex flex-column flex-md-row align-items-center justify-content-between gap-3'
                >
                  <!-- Informações -->
                  <div class='flex-grow-1 d'>
                    <h5 class='mb-1' id='$resultadoPesquisaidentificacao'>$identificacao</h5>

                    <p class='mb-0 text-muted' id='$resultadoPesquisalocalizacao'>
                       <strong>Localização:</strong>
                       $localizacao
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
                          height='2em'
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
      </div>
     

      ";

       }

       mysqli_stmt_close($stmt); 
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
                   <p>Nenhuma estante encontrada</p>
                 </div>
               </div>
             </div>
           </div>
          </div>
         </div>
        </div>
      </div>
    ";

      mysqli_stmt_close($stmt); 
      responder(false,$resp,"resposta");

    }

    //Termina consulta e encerra o estado de preparação
    //  Fecha uma declaração preparada
    mysqli_close($conexao);
     
  }else{
    mysqli_close($conexao);
    responder(true,"Não foi possível consultarmos nosso banco de dados!","notificacaoErrorEstante");
  }

   

?>