<?php

include_once "../../bdphp/conecta_bd.php" ;
include_once "../../funcoes/funcoes.php" ;

sleep(5);

// Verifica o Método Utilizado
if($_SERVER["REQUEST_METHOD"] !== "POST"){

   responder(true,"Falha ao tentar fazer a requisição!","notificacaoErrorEdicaoAutor");

}

      $id = $_POST["idEdicaoAutor"];

      $id = (int) descriptografar($id);

      $nome = isset($_POST["nomeEdicaoAutor"]) ? trim($_POST["nomeEdicaoAutor"]) : null;

      $nacionalidade = isset($_POST["nacionalidadeEdicaoAutor"]) ? trim($_POST["nacionalidadeEdicaoAutor"]) : null;

      $descricao = isset( $_POST["descricaoEdicaoAutor"]) ? trim($_POST["descricaoEdicaoAutor"]) : null;

// Validação de nome
      if(empty($nome) || $nome == null){

          mysqli_close($conexao);

          responder(true,"Nome é um campo obrigatório!","notificacaoErrorEdicaoNomeAutor");
      }else{

          if(mb_strlen($nome,'UTF-8') < 2 || mb_strlen($nome,'UTF-8') > 100){ // UTF-8 informa que qua À é uma letra só, já que é interpretado A e ` como dois caracteres diferentes
              mysqli_close($conexao); 
             responder(true,"Nome possui um tamanho inválido!","notificacaoErrorEdicaoNomeAutor");
          }  

          if(!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/u",$nome)){
              mysqli_close($conexao);
             responder(true,"Caracteres inválidos!","notificacaoErrorEdicaoNomeAutor");
          }

      }

   // Validação de descrição
      if(empty($descricao) || $descricao == null){ // Se tiver "", recebe null

         $descricao = null;
         
      }else{

         if(mb_strlen($descricao,"UTF-8") > 6000){
              mysqli_close($conexao);
             responder(true,"Descrição passou dos limites de caractreres!","notificacaoErrorEdicaoDescricaoAutor");
          }

          if(!preg_match("/^[a-zA-ZÀ-ÿ0-9\s'.!?,():;\"-]*$/u",$descricao)){ // * permite ter esses caracters e \s permite quebra de linha
             mysqli_close($conexao);
             responder(true,"Caracteres inválidos!","notificacaoErrorEdicaoDescricaoAutor");
          }
         
      }

   // Validação da nacionalidade
      if(empty($nacionalidade) || $nacionalidade == null){
          
         $nacionalidade = null;
          
      }else{

         if(mb_strlen($nacionalidade,'UTF-8') < 3 || mb_strlen($nacionalidade,'UTF-8') > 21){
              mysqli_close($conexao);
              responder(true, "Nacionalidade não atende os requisitos de tamanho!","notificacaoErrorEdicaoNacionalidadeAutor");
          }

          if(!preg_match("/^[a-zA-ZÀ-ÿ' -]*$/u",$nacionalidade)){
              mysqli_close($conexao);
              responder(true, "Caracteres inválidos!","notificacaoErrorEdicaoNacionalidadeAutor");
          }
      }

      if(empty($id)){

          mysqli_close($conexao);
          responder(true,"ID ausente, não é possível realizarmos a edição!","notificacaoErrorEdicaoIdAutor");

      }else{

        if(!preg_match("/^[0-9]+$/u",$id)){
           mysqli_close($conexao);
           responder(true,"ID deve ser um número","notificacaoErrorEdicaoIdAutor");

        }

      }


      $sql = "UPDATE autor SET
               
                autor = ?,
                nacionalidade = ?,
                descricao  = ?
            
              WHERE
                id = ?

            ";



         $stmt = mysqli_prepare($conexao,$sql); // Prepara uma instrução SQL para execução

         if(!$stmt){
      
            mysqli_close($conexao);
            responder(true,"Error ao tentar preparar a requisição","notificacaoErrorEdicaoAutor");
         }

         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 

         mysqli_stmt_bind_param($stmt,"sssi",$nome,$nacionalidade,$descricao,$id); //  Vincula variáveis a uma instrução preparada como parâmetros


         $edicao = mysqli_stmt_execute($stmt); // Executa uma declaração preparada

         $stmt = mysqli_stmt_close($stmt);

         if($edicao){
            mysqli_close($conexao);
            responder(false,"Autor atualizado com sucesso!","notificacaoSucessoEdicaoAutor");
         }else{
             
            mysqli_close($conexao);
            responder(true,"Falha ao atualizar autor!","notificacaoErrorEdicaoAutor");
         }

?>