<?php
session_start();


include_once "../../bdphp/conecta_bd.php" ;
include_once "../../funcoes/funcoes.php" ;

sleep(5);

if($_SERVER["REQUEST_METHOD"] !== "POST"){

   responder(true,"Falha ao tentar fazer a requisição!","notificacaoErrorBibliotecario");

}


$nomeBibliotecario = isset($_POST["pesquisaBibliotecarios"]) ? trim($_POST["pesquisaBibliotecarios"]) : null; //Se exite remove os espaços laterais, senão é null


//Validação do campo de busca por Bibliotecario
if(empty($nomeBibliotecario)) {
     responder(true,"Nome do Bibliotecário é obrigatório!","notificacaoErrorBibliotecario");
}else{
   
    if(mb_strlen($nomeBibliotecario,"UTF-8") < 2 || mb_strlen($nomeBibliotecario,"UTF-8") > 100) {
      responder(true,"Tamanho de caracteres inválido!","notificacaoErrorBibliotecario");
    }

    if(!preg_match("/^[a-zA-ZÀ-ÿ0-9@,_+' \-.]+$/u",$nomeBibliotecario)){
         // permite que tenha . _ + , @ -

     
      responder(true,"Caracteres inválidos!","notificacaoErrorBibliotecario");
    }
}


// Consulta SQL
   $sql = 
   "SELECT
     pessoa.id AS pessoa_id, bibliotecario.id AS bibliotecario_id, nome, email, cpf, imagem, senhaLogin, nivel, dataAdimissao, dataEgresso
    FROM 
    bibliotecario INNER JOIN pessoa ON(pessoa.id = bibliotecario.pessoa_id)
    WHERE  
     nome LIKE ? OR cpf LIKE ? OR email LIKE ?;";

   $stmt = mysqli_prepare($conexao, $sql); // Prepara uma instrução SQL para execução

  //Validação da preparação
      if(!$stmt){
          responder(true,"Falha ao preparar a consulta","notificacaoErrorBibliotecario");
      }

  $termodeBusca = "%" . $nomeBibliotecario . "%";
         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 

  //Vinculação dos ? à suas várriaveis
   mysqli_stmt_bind_param($stmt,"sss",$termodeBusca,$termodeBusca,$termodeBusca);  //  Vincula variáveis a uma instrução preparada como parâmetros

   $consulta = mysqli_stmt_execute($stmt);  // Executa uma declaração preparada

  //Verifica se  fez a consulta
  if($consulta){

     $bibliotecarios = mysqli_stmt_get_result($stmt); // Pega o resultado da consulta já que $Consulta só é bool

     $resp = "";


     //Preparação das Finchas e Enviso
     if(mysqli_num_rows($bibliotecarios) > 0){

        while($tupla = mysqli_fetch_assoc($bibliotecarios)){


              $id = (int) $tupla["bibliotecario_id"];
              $idPessoa = (int) $tupla["pessoa_id"];
              
              $idcriptografado = criptografar($id);
              $pessoaCriptografada= criptografar($id);

              $nome = validarDadosGeral($tupla["nome"]);
              $email = validarDadosGeral($tupla["email"]);
              $cpf = validarDadosGeral($tupla["cpf"]);
              $imagem = $tupla["imagem"];

              $dataAdmissao = validarDadosGeral($tupla["dataAdmissao"]);
              $dataAdmissao = date_create($dataAdmissao);
              $dataAdmissao = date_format($dataAdmissao,'d/m/Y');

              $dataEgresso = validarDadosGeral($tupla["dataEgresso"]);
              if(empty($dataEgresso) || $dataEgresso == null){
                 $dataEgresso="-";
              }else{
              $dataEgresso = date_create($dataEgresso);
              $dataEgresso = date_format($dataEgresso,'d/m/Y');
              }

              $nivel = validarDadosGeral($tupla["nivel"]);

              $senhaLogin = $tupla["senhaLogin"];

             
             if (empty($imagem) || $imagem == null) {
                 $imagem= "/pergByte/images/imgsusuarios/usuariogenerico.jpeg";
             }

             

              $informacao = "informacaoBibliotecario" . (string)$idcriptografado;
              $nomeCardinfo = "nomeBibliotecarioInfo" . (string)$idcriptografado;
              $emailCardinfo = "emailBibliotecarioInfo" . (string)$idcriptografado;
              $cpfCardinfo = "cpfBibliotecarioInfo" . (string)$idcriptografado;
              $imagemCardinfor = "imagemBibliotecarioInfo" . (string)$idcriptografado;
              $dataAdmissaoCardinfo = "dataAdmissaoBibliotecarioInfo" . (string)$idcriptografado;
              $dataEgressoCardinfo  ="dataEgressoBibliotecarioInfo" . (string)$idcriptografado;
              $nivelCardinfo = "nivelBibliotecarioInfo" . (string)$idcriptografado;

              $exclusao = "exclusaoBibliotecario" . (string)$idcriptografado;
              $nomeCardExclusao = "nomeBibliotecarioExclusao" . (string)$idcriptografado;
              $emailCardExclusao = "emailBibliotecarioExclusao" . (string)$idcriptografado;
              $cpfCardExclusao = "cpfBibliotecarioExclusao" . (string)$idcriptografado;
              $imagemCardExclusao = "imagemBibliotecarioExclusao" . (string)$idcriptografado;
              $dataAdmissaoCardExclusao = "dataAdmissaoBibliotecarioExclusao" . (string)$idcriptografado;
              $dataEgressoCardExclusao  ="dataEgressoBibliotecarioExclusao" . (string)$idcriptografado;
              $nivelCardExclusao = "nivelBibliotecarioExclusao" . (string)$idcriptografado;

              $btnFecharInformacao = "btnFecharInformacaoBibliotecario".(string)$idcriptografado;
              $btnSalvarAlteracoes = "btnSalvarAlteracoesBibliotecario".(string)$idcriptografado;
              $btnExluirBibliotecario = "btnExcluirBibliotecario". (string)$idcriptografado;

              $edicao = "edicaoBibliotecario" . (string)$idcriptografado;
              $formularioEdicao = "formularioEdicaoBibliotecario" . (string)$idcriptografado;
              $nomeformedicao = "nomeBibliotecarioEdicao" . (string)$idcriptografado;
              $emailformedicao = "emailBibliotecarioEdicao" . (string)$idcriptografado;
              $cpfformedicao = "cpfBibliotecarioEdicao" . (string)$idcriptografado;
              $imagemformedicao = "imagemBibliotecarioEdicao" . (string)$idcriptografado;
              $novaimagemgformedicao  ="novaimagemBibliotecarioEdicao" . (string)$idcriptografado;
              $dataAdmissaoformedicao = "dataAdmissaoBibliotecarioEdicao" . (string)$idcriptografado;
              $senhaLoginformedicao ="senhaLoginBibliotecarioEdicao" . (string)$idcriptografado;
              $confirmacaosenhaformedicao = "confirmacaoSenhaEdicao" . (string)$idcriptografado;
              $dataEgressoformedicao  ="dataEgressoBibliotecarioEdicao" . (string)$idcriptografado;
              $nivelformedicao = "nivelBibliotecarioEdicao" . (string)$idcriptografado;

              $cargocomumformedico = "cargoComumBibliotecarioEdicao"  . (string)$idcriptografado;
              $cargoadministrador = "cargoAdministradorBibliotecarioEdicao"  . (string)$idcriptografado;

              $resultadoPesquisa = "resultadoPesquisaBibliotecario" . (string)$idcriptografado;

              $resultadoPesquisaNome = "nomeBibliotecarioCard" . (string)$idcriptografado;
              $resultadoPesquisaemail = "emailBibliotecarioCard" . (string)$idcriptografado;

      $resp .= "
          

<!--Janela de Informações-->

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
              <p class='mb-0 text-muted text-break' id='$nomeCardinfo'><strong>Bibliotecario:</strong>$nome</p>

              <p class='mb-0 text-muted text-break' id='$dataAdmissaoCardinfo'>
                <strong>Data de Admissao:</strong> $dataAdmissao
              </p>

               <p class='mb-0 text-muted text-break' id='$dataEgressoCardinfo'>
                <strong>Data de Egresso:</strong> $dataEgresso
              </p>

              <p class='mb-0 text-muted text-break' id='$emailCardinfo'>
                <strong>Email:</strong> $email
              </p>

              <p class='mb-0 text-muted text-break' id='$cpfCardinfo'>
                <strong>CPF:</strong> $cpf
              </p>

            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
                id='$btnFecharInformacao'
              >
                Cancelar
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

              <input type='hidden' name='idExclusaoBibliotecario' value= '$idcriptografado'>
              <input type='hidden' name='idExclusaoPessoa' value= '$pessoaCriptografada'>

            <p class='mb-0 text-muted text-break' id='$nomeCardExclusao'><strong>Bibliotecario:</strong>$nome</p>

              <p class='mb-0 text-muted text-break' id='$dataAdmissaoCardExclusao'>
                <strong>Data de Admissao:</strong> $dataAdmissao
              </p>

               <p class='mb-0 text-muted text-break' id='$dataEgressoCardExclusao'>
                <strong>Data de Egresso:</strong> $dataEgresso
              </p>

              <p class='mb-0 text-muted text-break' id='$emailCardExclusao'>
                <strong>Email:</strong> $email
              </p>

              <p class='mb-0 text-muted text-break' id='$cpfCardExclusao'>
                <strong>CPF:</strong> $cpf
              </p>

              <h4>Você realmente deseja excluir este Bibliotecario ?</h4>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
              >
                Cancelar
              </button>
              <button type='button' class='btn btn-primary btnExcluirBibliotecario' id='$btnExluirBibliotecario'>Excluir</button>
            </div>
          </div>
        </div>
      </div>

    <!--Janela de edição-->
      <div class='modal' tabindex='-1' id='$edicao'>
        <div class='modal-dialog'>
          <div class='modal-content'>
            <div class='modal-header'>
              <h5 class='modal-title'>Editando...</h5>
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
                enctype='multipart/form-data'
                id='formularioEdicaoBibliotecario'
                class='d-flex flex-column align-items-center gap-3'
              >

              <div class='row g-3'>
                  <div class='col-12'>
                    <label for='$nomeformedicao' class='form-label'>Nome:</label>
                    <input type='text' value='$nome' class='form-control' id='$nomeformedicao' name='nomeEdicaoBibliotecario' required>
                    <span id='notificacaoErrorEdicaonomeBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                  </div>

                 <div class='col-12'>
                    <label for='$emailformedicao' class='form-label'>E-mail:</label>
                    <input type='email' value='$email' class='form-control' id='$emailformedicao' name='emailEdicaoBibliotecario' required>
                    <span id='notificacaoErrorEdicaoEmailBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                 </div>

                 <div class='col-7'>
                   <label for='$dataAdmissaoformedicao' class='form-label'>Data de Admissao:</label>
                   <input type='date'value='$dataAdmissao' class='form-control' id='$dataAdmissaoformedicao' name='dataAdmissaoEdicaoBibliotecario' required>
                   <span id='notificacaoErrorEdicaoDataAdmissaoBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                 </div>

                  <div class='col-7'>
                   <label for='$dataEgressoformedicao' class='form-label'>Data de Egresso:</label>
                   <input type='date'value='$dataEgresso' class='form-control' id='$dataEgressoformedicao' name='dataEgressoEdicaoBibliotecario' required>
                   <span id='notificacaoErrorEdicaoDataEgressoBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                 </div>

                 <div class='col-8'>
                  <label for='$cpfformedicao' class='form-label'>CPF:</label>
                  <input type='text'
                     class='form-control'
                     id='$cpfformedicao'
                     name='cpfEdicaoBibliotecario'
                     value='$cpf'
                     placeholder='000.000.000-00'
                     maxlength='14'
                     required>
                  <span id='notificacaoErrorEdicaoCPFBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                 </div>

                 <div class='col-10 d-flex flex-column gap-2'>

                   <label for='$imagemformedicao' class='form-label'>Imagem de Perfil:</label>
                   
                  
                      <img
                        id='$imagemformedicao'
                        src='$imagem'
                        alt='Foto Usuário'
                        style='width: 8em; height: 8em; object-fit: cover; object-position: center;'
                      >
                 
                  
                   <p>Nova Imagem:</p>
                   <input type='file' class='form-control' id='$novaimagemgformedicao' name='imagemEdicaoBibliotecario'> 
                  
                   <span id='notificacaoErrorEdicaoImagemBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                 </div>

                 <div class='col-8 d-flex flex-column gap-2'>
                  <label for='$senhaLoginformedicao' class='form-label'>Senha:</label>
                  <input type='password' value='$senhaLogin' class='form-control' id='$senhaLogin' name='senhaEdicaoBibliotecario' required>
                  <span id='notificacaoErrorEdicaoSenhaBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                 </div>

                 <div class='col-8 d-flex flex-column gap-2'>
                   <label for='$confirmacaosenhaformedicao' class='form-label'>Confirmar Senha:</label>
                   <input type='password' value='$senhaLogin' class='form-control' id='$confirmacaosenhaformedicao' name='confirmarSenhaEdicaoBibliotecario' required>
                   <span id='notificacaoErrorEdicaoConfirmacaoSenhaBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                 </div>

                <div class='col-12 d-flex flex-column gap-2'>
                  <p>Nível do cargo:</p>
                  <div class='input-group d-flex flex-row gap-2'>
                    <input type='radio' id='$cargocomumformedico' name='cargo' value='comum'>
                    <label for='$cargocomumformedico'>Comum</label>
                  </div>
                  <div class='input-group d-flex flex-row gap-2'>
                    <input type='radio' id='$cargoadministrador' name='cargo' value='administrador'>
                    <label for='$cargoadministrador'>Administrador</label>
                  </div>
                 <span id='notificacaoErrorEdicaoCargoBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>
                </div>

                 <span id='notificacaoErrorEdicaoIDBibliotecario$idcriptografado' class='text-danger notificacoesErrorBibliotecario'></span>


                 <input type='hidden' name='idEdicaoBibliotecario' value= '$idcriptografado'>
                 <input type='hidden' name='idEdicaoPessoa' value= '$pessoaCriptografada'>
              </div>
            </form>
          </div>

            <div class='modal-footer'>
              <button type='button' class='btn btn-danger' data-bs-dismiss='modal'>
                Cancelar
              </button>
              <button type='button' class='btn btn-primary btnSalvarAlteracoesBibliotecario' id='$btnSalvarAlteracoes'>
                Salvar Alterações
              </button>
            </div>
          </div>
          </div>
        </div>
      </div>

      
      <!--Resultados da Pesquisa-->
      <div class='row justify-content-center ms-5'>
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
                  <!-- Foto -->
                  <img
                    class='rounded-circle'
                    alt='Imagem Usuário'
                    src='$imagem'
                    width='90'
                    height='90'
                    style='border: 3px solid #205bc7;'
                  />

                  <!-- Informações -->
                  <div class='flex-grow-1 d'>
                    <h5 class='mb-1'>$nome</h5>
                    <p class='mb-0 text-muted'>
                      Email: $email
                    </p>
                  </div>

                  <!-- Botões -->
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
                   <p>Nenhum Bibliotecario encontrado</p>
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
    responder(true,"Não foi possível consultarmos nosso banco de dados!","notificacaoErrorBibliotecario");
  }

   

?>