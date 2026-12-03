<?php 
   include_once '../../bdphp/conecta_bd.php';
   include_once '../../funcoes/funcoes.php';

   


   if($_SERVER["REQUEST_METHOD"] !== "POST"){  

       mysqli_close($conexao);
      responder(true,"Falha ao tentar fazer a requisição","notificacaoErrorBibliotecario");
      
   }else{ 

      //Trim() para remover os espaços em branco das laterais

      //isset()Verificar se o campo exites.

      $nome = isset($_POST["nomeCadastroBibliotecario"]) ? trim($_POST["nomeCadastroBibliotecario"]) : null;

      $senha = isset($_POST["senhaCadastroBibliotecario"])? trim($_POST["senhaCadastroBibliotecario"]) : null;

      $confirmacaoSenha = isset($_POST["confirmacaoSenhaCadastroBibliotecario"]) ? trim($_POST["confirmacaoSenhaCadastroBibliotecario"]) : null;

      $email = isset($_POST["emailCadastroBibliotecario"])? trim($_POST["emailCadastroBibliotecario"]) : null;

      $cpf  = isset($_POST["cpfCadastroBibliotecario"])? trim($_POST["cpfCadastroBibliotecario"])  : null;

      $cargo = isset($_POST["cargoCadastroBibliotecario"])? trim($_POST["cargoCadastroBibliotecario"])  : null;

      $dataAdmissao = isset($_POST["dataAdmissaoCadastroBibliotecario"])? trim($_POST["dataAdmissaoCadastroBibliotecario"]) : null;


   // Validação de nome
      if(empty($nome) || $nome == null){

          mysqli_close($conexao);

          responder(true,"Nome é um campo obrigatório!","notificacaoErrorNomeBibliotecario");
      }else{

          if(mb_strlen($nome,'UTF-8') < 2 || mb_strlen($nome,'UTF-8') > 100){ // UTF-8 informa que qua À é uma letra só, já que é interpretado A e ` como dois caracteres diferentes
              mysqli_close($conexao); 
              responder(true,"Nome possui um tamanho inválido!","notificacaoErrorNomeBibliotecario");
          }  

          if(!preg_match("/^[a-zA-ZÀ-ÿ0-9' -]+$/u",$nome)){
              mysqli_close($conexao);
              responder(true,"Caracteres inválidos!","notificacaoErrorNomeBibliotecario");
          }

      }

      if(empty($email) ||  $email == null){
            mysqli_close($conexao);
            responder(true,"Email é um campo obrigatório!","notificacaoErrorEmailBibliotecario");
      }else{
          
          $emailvalido = validarEmail($email);

          if(!$emailvalido){
              mysqli_close($conexao); 
             responder(true,"email inválido!","notificacaoErrorEmailBibliotecario");
          }
          
      }

      if(empty($cpf) || $cpf == null){
            mysqli_close($conexao);
            responder(true,"CPF é um campo obrigatório!","notificacaoErrorCPFBibliotecario");
      }else{
           
          $cpfvalido = validarCPF($cpf);

          if(!$cpfvalido){
              mysqli_close($conexao);
              responder(true,"CPF inválido!","notificacaoErrorCPFBibliotecario");
          }

          $cpf = str_replace(['.','-'],'',$cpf);
      }

      if(empty($dataAdmissao) || $dataAdmissao == null){
            mysqli_close($conexao); 
            responder(true,"Data de admissão é obrigatória!","notificacaoErrorDataAdmissaoBibliotecario");
      }else{
         
            date_default_timezone_set('America/Sao_Paulo');

            $dtAutal = date('Y-m-d');

           if($dataAdmissao > $dtAutal){
              mysqli_close($conexao); 
              responder(true,"Data de admissão inválida!","notificacaoErrorDataAdmissaoBibliotecario");
           }
      }

      if(empty($cargo) || $cargo == null){
              mysqli_close($conexao); 
              responder(true,"Cargo é um campo obrigatório!","notificacaoErrorCargoBibliotecario");
      }else{
             
           if($cargo !== 'comum' && $cargo !== "administrador"){
                mysqli_close($conexao); 
                responder(true,"Cargo inválido!","notificacaoErrorCargoBibliotecario");
           }
      }

      if(empty($senha) || $senha == null){
                mysqli_close($conexao); 
                responder(true,"Senha é obrigatória!","notificacaoErrorSenhaBibliotecario");
      }else{
           
                $senhaValida = validarSenha($senha);

                if(!$senhaValida){
                   mysqli_close($conexao); 
                   responder(true,"Senha inválida para cadastro!","notificacaoErrorSenhaBibliotecario");
                }
      }

      if(empty($confirmacaoSenha) || $confirmacaoSenha == null){
                mysqli_close($conexao); 
                responder(true,"É obrigatório a confirmação da senha!","notificacaoErrorConfirmacaoSenhaBibliotecario");
      }else{

             $senhaconfvalida = validarSenha($confirmacaoSenha);
             
             if(!$senhaconfvalida){
                mysqli_close($conexao); 
                responder(true,"Senha inválida para cadastro!","notificacaoErrorConfirmacaoSenhaBibliotecario");
             }

             if($senha !== $confirmacaoSenha){
                mysqli_close($conexao); 
                responder(true,"Senhas incompatíveis!","notificacaoErrorConfirmacaoSenhaBibliotecario");
             }

       //Esqueci de colocar password_hash()
             
      }


      $tipo = "bibliotecario";

       $img = "";

       if(empty($img) || $img == null ){
             $img = null;
       }
   
      //SQL para o cadastro

         $sql1 = "INSERT INTO pessoa (nome, email, senhaLogin, cpf, tipo, imagem) VALUES (?,?,?,?,?,?)";

         $stmt = mysqli_prepare($conexao,$sql1);

         if(!$stmt){
      
            mysqli_close($conexao);
            responder(true,"Error ao tentar preparar a requisição","notificacaoErrorBibliotecario");
         }

         mysqli_stmt_bind_param($stmt,"ssssss",$nome,$email,$senha,$cpf,$tipo,$img);


         $criacaop = mysqli_stmt_execute($stmt);

         mysqli_stmt_close($stmt);

         if($criacaop){

            $dataEgresso = null;

            $idPessoa = mysqli_insert_id($conexao); // retorno o id gerado por uma consulta INSERT anterior

            $sql2 = "INSERT INTO bibliotecario (dataAdimissao, nivel, dataEgresso, pessoa_id) VALUES (?,?,?,?)";

         // s -> String
         // i -> inteiro/bool
         // d -> Decimal/Float
         // b -> dados binários e IMG 


            $stmt = mysqli_prepare($conexao,$sql2);

            if(!$stmt){
                
               mysqli_close($conexao);
               responder(true,"Error ao tentar preparar a requisição","notificacaoErrorBibliotecario");
            }


            mysqli_stmt_bind_param($stmt,"sssi",$dataAdmissao,$cargo,$dataEgresso,$idPessoa);

            $criacaob = mysqli_stmt_execute($stmt);

            if($criacaob){
               mysqli_close($conexao);
               responder(false,"Sucesso ao cadastrar bibliotecario!","notificacaoSucessoBibliotecario"); 
            }else{
               mysqli_close($conexao);
               responder(true,"Falha ao cadastrar bibliotecario!","notificacaoErrorBibliotecario"); 
            }
            
         }else{
             
            mysqli_close($conexao);
            responder(true,"Falha ao cadastrar Bibliotecario!","notificacaoErrorBibliotecario");
         }


      }
 
    
?>
