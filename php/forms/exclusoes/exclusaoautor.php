<?php

include_once "../../bdphp/conecta_bd.php" ;
include_once "../../funcoes/funcoes.php" ;


if($_SERVER["REQUEST_METHOD"] !== "POST"){

   responder(true,"Falha ao tentar fazer a requisição!","notificacaoErrorAutor");

}


      $id = isset($_POST["idExclusaoAutor"]) ? (int) descriptografar($_POST["idExclusaoAutor"]) : 0;

      if(empty($id)){

          mysqli_close($conexao);
          responder(true,"ID ausente, não é possível realizarmos a exclusão!","notificacaoErrorAutor");

      }else{

        if(!preg_match("/^[0-9]+$/u",$id)){
           mysqli_close($conexao);
           responder(true,"ID deve ser um número","notificacaoErrorAutor");

        }

        if($id <= 0){
           mysqli_close($conexao);
           responder(true,"ID inválido","notificacaoErrorAutor");
        }

      }

      $sql = "SELECT autor_id FROM autoria WHERE autor_id = ?";

       $stmt = mysqli_prepare($conexao,$sql);  // Prepara uma instrução SQL para execução

         if(!$stmt){
            mysqli_close($conexao);
            responder(true,"Error ao tentar preparar a requisição","notificacaoErrorAutor");
         }

         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 


         mysqli_stmt_bind_param($stmt,"i",$id); //  Vincula variáveis a uma instrução preparada como parâmetros

         
         $verificacaoExclusao = mysqli_stmt_execute($stmt); // Executa uma declaração preparada

         if(!$verificacaoExclusao){

             mysqli_stmt_close($stmt); // Fecha a declaração preparada se não foi possível fazer a verificação
             mysqli_close($conexao);
             responder(true,"Falha ao fazer a verificação de relações!","notificacaoErrorAutor");

         }else{

            $relacao = mysqli_stmt_get_result($stmt); //pega o resultado da verificação

             mysqli_stmt_close($stmt); //  Fecha uma declaração preparada
            // Fecha a conexão com a verificação, para fazer uma nova para exclusão

            //Verifica se o autor possui relação com livros
            if(mysqli_num_rows($relacao) === 0){

                $sqlDelecao = "DELETE FROM autor WHERE autor.id = ?";

                $stmt = mysqli_prepare($conexao,$sqlDelecao); //Prepara o comando de deleção

                if(!$stmt){
                    mysqli_close($conexao);
                    responder(true,"Falha ao preparar a deleção!","notificacaoErrorAutor");
                }

               mysqli_stmt_bind_param( $stmt,"i",$id);

               $exclusao = mysqli_stmt_execute($stmt);


                //Verificação de realizou a exclusao
               if(!$exclusao){
                    mysqli_stmt_close($stmt); //  Fecha uma declaração preparada
                    mysqli_close($conexao);
                   responder(true,"Falha ao excluir o autor!","notificacaoErrorAutor");

               }else{

                    mysqli_stmt_close($stmt); //  Fecha uma declaração preparada
                    mysqli_close($conexao);
                    responder(false,"Autor foi excluído com sucesso!","notificacaoSucessoAutor");
               }


            }else{
               mysqli_close($conexao);
               responder(true,"O autor possui relações com livros!","notificacaoErrorAutor");
               
            }

         }

        
?>