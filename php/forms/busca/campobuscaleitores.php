<?php

use Vtiful\Kernel\Format;

 session_start();

include_once "../../bdphp/conecta_bd.php" ;
include_once "../../funcoes/funcoes.php" ;

sleep(5);

if($_SERVER["REQUEST_METHOD"] !== "POST"){

   responder(true,"Falha ao tentar fazer a requisição!","notificacaoErrorLeitor");

}


$nomeLeitor = isset($_POST["pesquisaLeitores"]) ? trim($_POST["pesquisaLeitores"]) : null; //Se exite remove os espaços laterais, senão é null


//Validação do campo de busca por Leitor
if(empty($nomeLeitor)) {
     responder(true,"Nome do Leitor é obrigatório!","notificacaoErrorLeitor");
}else{
   
    if(mb_strlen($nomeLeitor,"UTF-8") < 2 || mb_strlen($nomeLeitor,"UTF-8") > 100) {
      responder(true,"Tamanho de caracteres inválido!","notificacaoErrorLeitor");
    }

    if(!preg_match("/^[a-zA-ZÀ-ÿ0-9@,_+' \-.]+$/u",$nomeLeitor)){
         // permite que tenha .
     
      responder(true,"Caracteres inválidos!","notificacaoErrorLeitor");
    }
}


// Consulta SQL
   $sql = 
   "SELECT
     pessoa.id AS pessoa_id, leitor.id AS leitor_id, nome, email, cpf, imagem, dataNascimento, senhaLogin
    FROM 
    leitor INNER JOIN pessoa ON(pessoa.id = leitor.pessoa_id)
    WHERE  
     nome LIKE ? OR cpf LIKE ? OR email LIKE ?;";

   $stmt = mysqli_prepare($conexao, $sql); // Prepara uma instrução SQL para execução

  //Validação da preparação
      if(!$stmt){
          responder(true,"Falha ao preparar a consulta","notificacaoErrorLeitor");
      }

  $termodeBusca = "%" . $nomeLeitor . "%";
         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 

  //Vinculação dos ? à suas várriaveis
   mysqli_stmt_bind_param($stmt,"sss",$termodeBusca,$termodeBusca,$termodeBusca);  //  Vincula variáveis a uma instrução preparada como parâmetros

   $consulta = mysqli_stmt_execute($stmt);  // Executa uma declaração preparada

  //Verifica se  fez a consulta
  if($consulta){

     $leitores = mysqli_stmt_get_result($stmt); // Pega o resultado da consulta já que $Consulta só é bool

     $resp = "";


     //Preparação das Finchas e Enviso
     if(mysqli_num_rows($leitores) > 0){

        while($tupla = mysqli_fetch_assoc($leitores)){


              $id = (int) $tupla["leitor_id"];
              $idPessoa = (int) $tupla["pessoa_id"];
              
              $idcriptografado = criptografar($id);
              $pessoaCriptografada = criptografar($id);

              $nome = validarDadosGeral($tupla["nome"]);
              $email = validarDadosGeral($tupla["email"]);
              $cpf = validarDadosGeral($tupla["cpf"]);
              $imagem = $tupla["imagem"];

              $dataNascimento = validarDadosGeral($tupla["dataNascimento"]);

              $dataNascimento1 = date_create($dataNascimento);
              $dataNascimento1 = date_format($dataNascimento1,'d/m/Y');

              $senhaLogin = $tupla["senhaLogin"];

             

             if (empty($imagem) || $imagem == null) {
                 $imagem= "/pergByte/images/imgsusuarios/usuariogenerico.jpeg";
             }

              $informacao = "informacaoLeitor" . (string)$idcriptografado;
              $nomeCardinfo = "nomeLeitorInfo" . (string)$idcriptografado;
              $emailCardinfo = "emailLeitorInfo" . (string)$idcriptografado;
              $cpfCardinfo = "cpfLeitorInfo" . (string)$idcriptografado;
              $imagemCardinfor = "imagemLeitorInfo" . (string)$idcriptografado;
              $dataNascimentoCardinfo = "dataNascimentoLeitorInfo" . (string)$idcriptografado;

              $exclusao = "exclusaoLeitor" . (string)$idcriptografado;
              $nomeCardExclusao = "nomeLeitorExclusao" . (string)$idcriptografado;
              $emailCardExclusao = "emailLeitorExclusao" . (string)$idcriptografado;
              $cpfCardExclusao = "cpfLeitorExclusao" . (string)$idcriptografado;
              $imagemCardExclusao = "imagemLeitorExclusao" . (string)$idcriptografado;
              $dataNascimentoCardExclusao = "dataNascimentoLeitorExclusao" . (string)$idcriptografado;

              $btnFecharInformacao = "btnFecharInformacaoLeitor".(string)$idcriptografado;
              $btnSalvarAlteracoes = "btnSalvarAlteracoesLeitor".(string)$idcriptografado;
              $btnExluirLeitor = "btnExcluirLeitor". (string)$idcriptografado;

              $edicao = "edicaoLeitor" . (string)$idcriptografado;
              $formularioEdicao = "formularioEdicaoLeitor" . (string)$idcriptografado;
              $nomeformedicao = "nomeLeitorEdicao" . (string)$idcriptografado;
              $emailformedicao = "emailLeitorEdicao" . (string)$idcriptografado;
              $cpfformedicao = "cpfLeitorEdicao" . (string)$idcriptografado;
              $imagemformedicao = "imagemLeitorEdicao" . (string)$idcriptografado;
              $novaimagemgformedicao = "novaimagemLeitorEdicao" . (string)$idcriptografado;
              $dataNascimentoformedicao = "dataNascimentoLeitorEdicao" . (string)$idcriptografado;
              $senhaLoginformedicao ="senhaLoginLeitorEdicao" . (string)$idcriptografado;
              $confirmacaosenhaformedicao = "confirmacaoSenhaEdicao" . (string)$idcriptografado;

              $resultadoPesquisa = "resultadoPesquisaLeitor" . (string)$idcriptografado;

              $resultadoPesquisaNome = "nomeLeitorCard" . (string)$idcriptografado;
              $resultadoPesquisaemail = "emailLeitorCard" . (string)$idcriptografado;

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
              <p class='mb-0 text-muted text-break' id='$nomeCardinfo'><strong>Leitor:</strong>$nome</p>

              <p class='mb-0 text-muted text-break' id='$dataNascimentoCardinfo'>
                <strong>Data de Nascimento:</strong> $dataNascimento1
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

              <input type='hidden' name='idExclusaoLeitor' value= '$idcriptografado'>
              <input type='hidden' name='idExclusaoPessoa' value= '$idPessoa'>

              <p class='mb-0 text-muted text-break' id='$nomeCardExclusao'><strong>Leitor:</strong>$nome</p>

              <p class='mb-0 text-muted text-break' id='$dataNascimentoCardExclusao'>
                <strong>Data de Nascimento:</strong>$dataNascimento1
              </p>

              <p class='mb-0 text-muted text-break' id='$emailCardExclusao'>
                <strong>Email:</strong>$email
              </p>

              <p class='mb-0 text-muted text-break' id='$cpfCardExclusao'>
                <strong>CPF:</strong>$cpf
              </p>

              <h4>Você realmente deseja excluir este leitor ?</h4>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
              >
                Cancelar
              </button>
              <button type='button' class='btn btn-primary btnExcluirLeitor' id='$btnExluirLeitor'>Excluir</button>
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
                id='$formularioEdicao'
                class='d-flex flex-column align-items-center gap-3'
              >

              <div class='row g-3'>
                  <div class='col-12'>
                    <label for='$nomeformedicao' class='form-label'>Nome:</label>
                    <input type='text' value='$nome' class='form-control' id='$nomeformedicao' name='nomeEdicaoLeitor' required>
                    <span id='notificacaoErrorEdicaoNomeLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>
                  </div>

                 <div class='col-12'>
                    <label for='$emailformedicao' class='form-label'>E-mail:</label>
                    <input type='email' value='$email' class='form-control' id='$emailformedicao' name='emailEdicaoLeitor' required>
                    <span id='notificacaoErrorEdicaoEmailLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>
                 </div>

                 <div class='col-7'>
                   <label for='$dataNascimentoformedicao' class='form-label'>Data de Nascimento:</label>
                   <input type='date'value='$dataNascimento' class='form-control' id='$dataNascimentoformedicao' name='dataNascimentoEdicaoLeitor' required>
                   <span id='notificacaoErrorEdicaoDataNascimentoLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>
                 </div>

                 <div class='col-8'>
                  <label for='$cpfformedicao' class='form-label'>CPF:</label>
                  <input type='text'
                     class='form-control'
                     id='$cpfformedicao'
                     name='cpfEdicaoLeitor'
                     value='$cpf'
                     placeholder='000.000.000-00'
                     maxlength='14'
                     required>
                  <span id='notificacaoErrorEdicaoCPFLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>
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
                   <input type='file' class='form-control' id='$novaimagemgformedicao' name='imagemEdicaoLeitor'> 
                  
                   <span id='notificacaoErrorEdicaoImagemLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>
                 </div>

                 <div class='col-8 d-flex flex-column gap-2'>
                  <label for='$senhaLoginformedicao' class='form-label'>Senha:</label>
                  <input type='password' value='$senhaLogin' class='form-control' id='$senhaLoginformedicao' name='senhaEdicaoLeitor' required>
                  <span id='notificacaoErrorEdicaoSenhaLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>
                 </div>

                 <div class='col-8 d-flex flex-column gap-2'>
                   <label for='$confirmacaosenhaformedicao' class='form-label'>Confirmar Senha:</label>
                   <input type='password' value='$senhaLogin' class='form-control' id='$confirmacaosenhaformedicao' name='confirmarSenhaEdicaoLeitor' required>
                   <span id='notificacaoErrorEdicaoConfirmacaoSenhaLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>
                 </div>

                 <span id='notificacaoErrorEdicaoIdLeitor$idcriptografado' class='text-danger notificacoesErrorLeitor'></span>


                 <input type='hidden' name='idEdicaoLeitor' value= '$idcriptografado'>
                 <input type='hidden' name='idEdicaoPessoa' value= '$idPessoa'>
              </div>
            </form>
          </div>

            <div class='modal-footer'>
              <button type='button' class='btn btn-danger' data-bs-dismiss='modal'>
                Cancelar
              </button>
              <button type='button' class='btn btn-primary btnSalvarAlteracoesLeitor' id='$btnSalvarAlteracoes'>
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
                   <p>Nenhum leitor encontrado</p>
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
    responder(true,"Não foi possível consultarmos nosso banco de dados!","notificacaoErrorLeitor");
  }

   

?>