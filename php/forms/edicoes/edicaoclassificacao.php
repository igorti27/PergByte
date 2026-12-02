<?php 

   include_once '../../bdphp/conecta_bd.php';
   include_once '../../funcoes/funcoes.php';

   


   if($_SERVER["REQUEST_METHOD"] !== "POST"){  

       mysqli_close($conexao);
       responder(true,"Falha ao tentar fazer a requisição","notificacaoErrorClassificacao");
      
   }else{ 

      //Trim() para remover os espaços em branco das laterais

      //isset()Verificar se o campo exites.
      $id = $_POST["idEdicaoClassificacao"];

      $id =  (int) descriptografar($id);

      $nome = isset($_POST["nomeEdicaoClassificacao"]) ? trim($_POST["nomeEdicaoClassificacao"]) : null;

      $codigo = isset($_POST["codigoCDDEdicaoClassificacao"]) ? trim($_POST["codigoCDDEdicaoClassificacao"]) : null;

      $descricao = isset( $_POST["descricaoEdicaoClassificacao"]) ? trim($_POST["descricaoEdicaoClassificacao"]) : null;

   // Validação de nome
      if(empty($nome) || $nome == null){

          mysqli_close($conexao);

          responder(true,"Nome é um campo obrigatório!","notificacaoErrorEdicaonome");

      }else{

          if(mb_strlen($nome,'UTF-8') < 2 || mb_strlen($nome,'UTF-8') > 100){ // UTF-8 informa que qua À é uma letra só, já que é interpretado A e ` como dois caracteres diferentes
              mysqli_close($conexao); 
              responder(true,"Nome possui um tamanho inválido!","notificacaoErrorEdicaonome");
          }  

          if(!preg_match("/^[\p{L}\s,;:()0-9\"'.\/\-]+$/u",$nome)){
            // \p{L} -> permite a letras maiuśculas e minúsculas acentuda ou não acenuada, sem os carecteres matemáticos
           // \s -> permite espaços em branco 
          //0-9 -> números    0.383 
         // \/ -> Permite /  EX: 564/474
        // - -> permite -  "História Grego-Romana"
       // \" -> permite " "Ciência da Computação" 
              mysqli_close($conexao);
              responder(true,"Caracteres inválidos!","notificacaoErrorEdicaonome");
          }

      }

   // Validação de descrição
      if(empty($descricao)){ // Se tiver "", recebe null

         $descricao = null;
         
      }else{

         if(mb_strlen($descricao,"UTF-8") > 6000){
              mysqli_close($conexao);
             responder(true,"Descrição passou dos limites de caractreres!","notificacaoErrorEdicaoDescricaoClassificacao");
          }

          if(!preg_match("/^[a-zA-ZÀ-ÿ0-9\s'.!?,():;\"-]*$/u",$descricao)){ // * permite ter esses caracters e \s permite quebra de linha
             mysqli_close($conexao);
             responder(true,"Caracteres inválidos!","notificacaoErrorEdicaoDescricaoClassificacao");
          }
         
      }

   // Validação da codigo
      if(empty($codigo)){
          mysqli_close($conexao);
          responder(true,"O código CDD é obrigatório","notificacaoErrorEdicaocodigoCDDClassificacao");
         
          
      }else{

         if(mb_strlen($codigo,'UTF-8') < 3 || mb_strlen($codigo,'UTF-8') > 30){
              mysqli_close($conexao);
             responder(true, "codigo não atende os requisitos de tamanho!","notificacaoErrorEdicaocodigoCDDClassificacao");
          }

          $valido = validarCDD($codigo);

          if(!$valido){
             mysqli_close($conexao);
             responder(true,"Código CDD inválido!","notificacaoErrorEdicaocodigoCDDClassificacao");
          }
         
      }

      //SQL para o Edicao

         $sql = "UPDATE classificacao SET
               
                nome = ?,
                codigoCDD = ?,
                descricao  = ?
            
                WHERE
                id = ?
         ";

         $stmt = mysqli_prepare($conexao,$sql);  // Prepara uma instrução SQL para execução

         if(!$stmt){
      
            mysqli_close($conexao);
            responder(true,"Error ao tentar preparar a requisição","notificacaoErrorClassificacao");
         }

         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 


         mysqli_stmt_bind_param($stmt,"sssi",$nome,$codigo,$descricao,$id); //  Vincula variáveis a uma instrução preparada como parâmetros

         
         $criacao = mysqli_stmt_execute($stmt); // Executa uma declaração preparada

         $stmt = mysqli_stmt_close($stmt); //  Fecha uma declaração preparada

         if($criacao){
            mysqli_close($conexao);
            responder(false,"Classificação editada com sucesso!","notificacaoSucessoClassificacao");
         }else{
             
            mysqli_close($conexao);
            responder(true,"Falha ao cadastrar classificação!","notificacaoErrorClassificacao");
         }


      }
 

?>
