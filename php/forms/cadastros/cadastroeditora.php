<?php 

   include_once '../../bdphp/conecta_bd.php';
   include_once '../../funcoes/funcoes.php';

   


   if($_SERVER["REQUEST_METHOD"] !== "POST"){  

       mysqli_close($conexao);
       responder(true,"Falha ao tentar fazer a requisição","notificacaoErrorEditora");
      
   }else{ 

      //Trim() para remover os espaços em branco das laterais

      //isset()Verificar se o campo exites.

      $nome = isset($_POST["nomeCadastroEditora"]) ? trim($_POST["nomeCadastroEditora"]) : null;

      $telefone = isset($_POST["telefoneCadastroEditora"]) ? trim($_POST["telefoneCadastroEditora"]) : null;

      $endereco = isset( $_POST["enderecoCadastroEditora"]) ? trim($_POST["enderecoCadastroEditora"]) : null;

      $cnpj = isset($_POST["enderecoCadastroEditora"]) ? trim($_POST["enderecoCadastroEditora"]) : null;

      $email =  isset($_POST["emailCadastroEditora"]) ? trim($_POST["emailCadastroEditora"]) : null;

   // Validação de nome
      if(empty($nome) || $nome == null){

          mysqli_close($conexao);

          responder(true,"Nome é um campo obrigatório!","notificacaoErrorNomeEditora");
      }else{

          if(mb_strlen($nome,'UTF-8') < 2 || mb_strlen($nome,'UTF-8') > 100){ // UTF-8 informa que qua À é uma letra só, já que é interpretado A e ` como dois caracteres diferentes
              mysqli_close($conexao); 
             responder(true,"Nome possui um tamanho inválido!","notificacaoErrorNomeEditora");
          }  

          if(!preg_match("/^[a-zA-ZÀ-ÿ0-9\.' -]+$/u",$nome)){
              mysqli_close($conexao);
             responder(true,"Caracteres inválidos!","notificacaoErrorNomeEditora");
          }

      }

      if(empty($email) || $email == null){
           mysqli_close($conexao);
           responder(true,"Nome é um campo obrigatório!","notificacaoErroremailEditora");

      }else{
          
           $emailvalido = validarEmail($email);

           if(!$emailvalido){
              mysqli_close($conexao);
              responder(true,"Nome é um campo obrigatório!","notificacaoErroremailEditora");

           }
      }

   // Validação de descrição
      if(empty($endereco)){ // Se tiver "", recebe null

         mysqli_close($conexao);
         responder(true,"Endereço é obrigatório!","notificacaoErrorEnderecoEditora");
         
      }else{

         if(mb_strlen($endereco,"UTF-8") > 6000){
              mysqli_close($conexao);
             responder(true,"Descrição passou dos limites de caractreres!","notificacaoErrorenderecoEditora");
          }

          if(!preg_match("/^[a-zA-ZÀ-ÿ0-9&\s'.,():;\"\-]+$/u",$endereco)){ // * permite ter esses caracters e \s permite quebra de linha
             mysqli_close($conexao);
             responder(true,"Caracteres inválidos!","notificacaoErrorenderecoEditora");
          }
         
      }

   // Validação da telefone
      if(empty($telefone)){
          
             mysqli_close($conexao);
             responder(true, "Telefone é obrigatório!","notificacaoErrortelefoneEditora");
          
      }else{

         if(mb_strlen($telefone,'UTF-8') < 3 || mb_strlen($telefone,'UTF-8') > 21){
              mysqli_close($conexao);
             responder(true, "telefone não atende os requisitos de tamanho!","notificacaoErrortelefoneEditora");
          }

          if(!preg_match("/^[a-zA-ZÀ-ÿ' -]*$/u",$telefone)){
              mysqli_close($conexao);
             responder(true, "Caracteres inválidos!","notificacaoErrortelefoneEditora");
          }
      }


      // Validação da telefone
      if(empty($cnpj)){
          
             mysqli_close($conexao);
             responder(true, "CNPJ é obrigatório!","notificacaoErrorcnpjEditora");
          
      }else{

           $cnpjValido = validar_cnpj($cnpj);

           if($cnpjValido){
              mysqli_close($conexao);
              responder(true, "CNPJ inválido!","notificacaoErrorcnpjEditora");
           }
      }



      //SQL para o cadastro

         $sql = "INSERT INTO Editora (nome, telefone, endereco, email, cnpj) VALUES (?,?,?,?,?)";

         $stmt = mysqli_prepare($conexao,$sql);  // Prepara uma instrução SQL para execução

         if(!$stmt){
      
            mysqli_close($conexao);
            responder(true,"Error ao tentar preparar a requisição","notificacaoErrorEditora");
         }

         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 


         mysqli_stmt_bind_param($stmt,"sss",$nome,$telefone,$endereco,$email,$cnpj); //  Vincula variáveis a uma instrução preparada como parâmetros

         
         $criacao = mysqli_stmt_execute($stmt); // Executa uma declaração preparada

         $stmt = mysqli_stmt_close($stmt); //  Fecha uma declaração preparada

         if($criacao){
            mysqli_close($conexao);
            responder(false,"Editora criado com sucesso!","notificacaoSucessoEditora");
         }else{
             
            mysqli_close($conexao);
            responder(true,"Falha ao cadastrar Editora!","notificacaoErrorEditora");
         }


      }
 

?>