<?php 
   include_once '../../bdphp/conecta_bd.php';
   include_once '../../funcoes/funcoes.php';

   


   if($_SERVER["REQUEST_METHOD"] !== "POST"){  

       mysqli_close($conexao);
      responder(true,"Falha ao tentar fazer a requisição","notificacaoErrorLeitor");
      
   }else{ 

      //Trim() para remover os espaços em branco das laterais

      //isset()Verificar se o campo exites.

      $nome = isset($_POST["nomeCadastroLeitor"]) ? trim($_POST["nomeCadastroLeitor"]) : null;

      $senha = isset($_POST["senhaCadastroLeitor"])? trim($_POST["senhaCadastroLeitor"]) : null;

      $confirmacaoSenha = isset($_POST["confirmacaoSenhaCadastroLeitor"]) ? trim($_POST["confirmacaoSenhaCadastroLeitor"]) : null;

      $email = isset($_POST["emailCadastroLeitor"])? trim($_POST["emailCadastroLeitor"]) : null;

      $cpf  = isset($_POST["cpfCadastroLeitor"])? trim($_POST["cpfCadastroLeitor"])  : null;

      $dataNascimento = isset($_POST["dataNascimentoCadastroLeitor"])? trim($_POST["dataNascimentoCadastroLeitor"])  : null;



   // Validação de nome
      if(empty($nome) || $nome == null){

          mysqli_close($conexao);

          responder(true,"Nome é um campo obrigatório!","notificacaoErrorNomeLeitor");
      }else{

          if(mb_strlen($nome,'UTF-8') < 2 || mb_strlen($nome,'UTF-8') > 100){ // UTF-8 informa que qua À é uma letra só, já que é interpretado A e ` como dois caracteres diferentes
              mysqli_close($conexao); 
              responder(true,"Nome possui um tamanho inválido!","notificacaoErrorNomeLeitor");
          }  

          if(!preg_match("/^[a-zA-ZÀ-ÿ0-9' -]+$/u",$nome)){
              mysqli_close($conexao);
              responder(true,"Caracteres inválidos!","notificacaoErrorNomeLeitor");
          }

      }

      if(empty($email) ||  $email == null){
            mysqli_close($conexao);
            responder(true,"Email é um campo obrigatório!","notificacaoErrorEmailLeitor");
      }else{
          
          $emailvalido = validarEmail($email);

          if(!$emailvalido){
              mysqli_close($conexao); 
             responder(true,"email inválido!","notificacaoErrorEmailLeitor");
          }
          
      }

      if(empty($cpf) || $cpf == null){
            mysqli_close($conexao);
            responder(true,"CPF é um campo obrigatório!","notificacaoErrorCPFLeitor");
      }else{
           
          $cpfvalido = validarCPF($cpf);

          if(!$cpfvalido){
              mysqli_close($conexao);
              responder(true,"CPF inválido!","notificacaoErrorCPFLeitor");
          }

          $cpf = str_replace(['.','-'],'',$cpf);
      }

      if(empty($dataNascimento) || $dataNascimento== null){
            mysqli_close($conexao); 
            responder(true,"Data de admissão é obrigatória!","notificacaoErrorDataAdmissaoLeitor");
      }else{
         
            date_default_timezone_set('America/Sao_Paulo');

            $dtAutal = date('Y-m-d');

           if($dataNascimento> $dtAutal){
              mysqli_close($conexao); 
              responder(true,"Data de admissão inválida!","notificacaoErrorDataAdmissaoLeitor");
           }
      }

      if(empty($senha) || $senha == null){
                mysqli_close($conexao); 
                responder(true,"Senha é obrigatória!","notificacaoErrorSenhaLeitor");
      }else{
           
                $senhaValida = validarSenha($senha);

                if(!$senhaValida){
                   mysqli_close($conexao); 
                   responder(true,"Senha inválida para cadastro!","notificacaoErrorSenhaLeitor");
                }
      }

      if(empty($confirmacaoSenha) || $confirmacaoSenha == null){
                mysqli_close($conexao); 
                responder(true,"É obrigatório a confirmação da senha!","notificacaoErrorConfirmacaoSenhaLeitor");
      }else{

             $senhaconfvalida = validarSenha($confirmacaoSenha);
             
             if(!$senhaconfvalida){
                mysqli_close($conexao); 
                responder(true,"Senha inválida para cadastro!","notificacaoErrorConfirmacaoSenhaLeitor");
             }

             if($senha !== $confirmacaoSenha){
                mysqli_close($conexao); 
                responder(true,"Senhas incompatíveis!","notificacaoErrorConfirmacaoSenhaLeitor");
             }

       //Esqueci de colocar password_hash()
             
      }


      $tipo = "leitor";

       $img = "";

       if(empty($img) || $img == null ){
             $img = null;
       }
   
      //SQL para o cadastro

         $sql1 = "INSERT INTO pessoa (nome, email, senhaLogin, cpf, tipo, imagem) VALUES (?,?,?,?,?,?)";

         $stmt = mysqli_prepare($conexao,$sql1);

         if(!$stmt){
      
            mysqli_close($conexao);
            responder(true,"Error ao tentar preparar a requisição","notificacaoErrorLeitor");
         }

         mysqli_stmt_bind_param($stmt,"ssssss",$nome,$email,$senha,$cpf,$tipo,$img);


         $criacaop = mysqli_stmt_execute($stmt);

         mysqli_stmt_close($stmt);

         if($criacaop){

             $realizarEmprestimo = true;

            $idPessoa = mysqli_insert_id($conexao); // retorno o id gerado por uma consulta INSERT anterior

            $sql2 = "INSERT INTO leitor (dataNascimento, realizarEmprestimo, pessoa_id) VALUES (?,?,?)";

         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 


            $stmt = mysqli_prepare($conexao,$sql2);

            if(!$stmt){
      
               mysqli_close($conexao);
               responder(true,"Error ao tentar preparar a requisição","notificacaoErrorLeitor");
            }

            $dataEgresso = null;

            mysqli_stmt_bind_param($stmt,"sis",$dataNascimento,$realizarEmprestimo,$idPessoa);

            $criacaob = mysqli_stmt_execute($stmt);

            if($criacaob){
               mysqli_close($conexao);
               responder(false,"Sucesso ao cadastrar Leitor!","notificacaoSucessoLeitor"); 
            }else{
               mysqli_close($conexao);
               responder(true,"Falha ao cadastrar Leitor!","notificacaoErrorLeitor"); 
            }
            
         }else{
             
            mysqli_close($conexao);
            responder(true,"Falha ao cadastrar Leitor!","notificacaoErrorLeitor");
         }


      }
 
    
?>
