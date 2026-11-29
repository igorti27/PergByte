<?php 

   include_once '../../bdphp/conecta_bd.php';
   include_once '../../funcoes/funcoes.php';

   


   if($_SERVER["REQUEST_METHOD"] !== "POST"){  

       mysqli_close($conexao);
      responder(true,"Falha ao tentar fazer a requisição","notificacaoErrorAutor");
      
   }else{ 

      //Trim() para remover os espaços em branco das laterais

      //isset()Verificar se o campo exites.

      $nome = "";

      $senha = "";

      $email = "";

      $cpf  = "";

      $cargo = "";


   // Validação de nome
      if(empty($nome) || $nome == null){

          mysqli_close($conexao);

          responder(true,"Nome é um campo obrigatório!","notificacaoErrorNomeAutor");
      }else{

          if(mb_strlen($nome,'UTF-8') < 2 || mb_strlen($nome,'UTF-8') > 100){ // UTF-8 informa que qua À é uma letra só, já que é interpretado A e ` como dois caracteres diferentes
              mysqli_close($conexao); 
             responder(true,"Nome possui um tamanho inválido!","notificacaoErrorNomeAutor");
          }  

          if(!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/u",$nome)){
              mysqli_close($conexao);
             responder(true,"Caracteres inválidos!","notificacaoErrorNomeAutor");
          }

      }

   // Validação de descrição
      if(empty($descricao)){ // Se tiver "", recebe null

         $descricao = null;
         
      }else{

         if(mb_strlen($descricao,"UTF-8") > 6000){
              mysqli_close($conexao);
             responder(true,"Descrição passou dos limites de caractreres!","notificacaoErrorDescricaoAutor");
          }

          if(!preg_match("/^[a-zA-ZÀ-ÿ0-9\s'.!?,():;\"-]*$/u",$descricao)){ // * permite ter esses caracters e \s permite quebra de linha
             mysqli_close($conexao);
             responder(true,"Caracteres inválidos!","notificacaoErrorDescricaoAutor");
          }
         
      }

   // Validação da nacionalidade
      if(empty($nacionalidade)){
          
         $nacionalidade = null;
          
      }else{

         if(mb_strlen($nacionalidade,'UTF-8') < 3 || mb_strlen($nacionalidade,'UTF-8') > 21){
              mysqli_close($conexao);
             responder(true, "Nacionalidade não atende os requisitos de tamanho!","notificacaoErrorNacionalidadeAutor");
          }

          if(!preg_match("/^[a-zA-ZÀ-ÿ' -]*$/u",$nacionalidade)){
              mysqli_close($conexao);
             responder(true, "Caracteres inválidos!","notificacaoErrorNacionalidadeAutor");
          }
      }

      //SQL para o cadastro

         $sql = "INSERT INTO autor (autor, nacionalidade, descricao) VALUES (?,?,?)";

         $stmt = mysqli_prepare($conexao,$sql);

         if(!$stmt){
      
            mysqli_close($conexao);
            responder(true,"Error ao tentar preparar a requisição","notificacaoErrorAutor");
         }

         mysqli_stmt_bind_param($stmt,"sss",$nome,$nacionalidade,$descricao);


         $criacao = mysqli_stmt_execute($stmt);

         $stmt = mysqli_stmt_close($stmt);

         if($criacao){
            mysqli_close($conexao);
            responder(false,"Autor criado com sucesso!","notificacaoSucessoAutor");
         }else{
             
            mysqli_close($conexao);
            responder(true,"Falha ao cadastrar autor!","notificacaoErrorAutor");
         }


      }
 

?>