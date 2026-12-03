 <?php
   
   session_start();

   include_once "php/bdphp/conecta_bd.php";
   include_once "php/funcoes/funcoes.php";

   $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
   $senha = isset($_POST["senha"]) ? trim($_POST["senha"]) : "";


   if(empty($email) || empty($senha)){
      $_SESSION["error"] = "
          <div class='bg-danger text-white w-25 mx-auto'>
             <span>Credenciais inválidos</span>
           </div>
      ";
      mysqli_close($conexao);
      header("location: index.php");
      die();
   }

   $emailValido = validarEmail($email);
   $senhaValida = validarSenha($senha);

   if(!$emailValido || !$senhaValida){
       $_SESSION["error"] = "
          <div class='bg-danger text-white w-25 mx-auto'>
             <span>Credenciais inválidos</span>
           </div>
      ";
       mysqli_close($conexao);
       header("location: index.php");
       die();
   }

   $sql = "SELECT pessoa.id, nome, email, senhaLogin, tipo, nivel, dataNascimento FROM pessoa LEFT OUTER JOIN leitor ON (pessoa.id = leitor.pessoa_id) LEFT OUTER JOIN bibliotecario ON (pessoa.id = bibliotecario.pessoa_id) WHERE pessoa.email = ? AND pessoa.senhaLogin = ?";

   $stmt =  mysqli_prepare($conexao,$sql);


   if($stmt){

      mysqli_stmt_bind_param($stmt,"ss",$email,$senha);
      mysqli_stmt_execute($stmt);

      $consulta = mysqli_stmt_get_result($stmt);
      mysqli_stmt_close($stmt);

      if(mysqli_num_rows($consulta) > 0){ 

         while($tupla = mysqli_fetch_assoc($consulta)){

            if($email == $tupla["email"] && $senha == $tupla["senhaLogin"]){
                      if($tupla["tipo"] == "bibliotecario"){
                          if($tupla["nivel"] == "administrador"){ // Bibliotecário de Nível Administrador

                               $_SESSION["usuario"] = [
                           
                                "id" => $tupla["id"],
                                "nome" => $tupla["nome"],
                                "tipo" => $tupla["tipo"],
                                "nivel" => $tupla["nivel"],
                                "perfil" => 'bibliotecarioAdministrador'
                               ];

                              header("location: http://localhost/pergByte/pages/pesquisarlivros.php");
                              mysqli_close($conexao);
                              die();  
                          }else{ // Bibliotecário de Nível Comum

                            $_SESSION["usuario"] = [
                           
                               "id" => $tupla["id"],
                               "nome" => $tupla["nome"],
                               "tipo" => $tupla["tipo"],
                               "nivel" => $tupla["nivel"],
                               "perfil" => 'bibliotecarioComum'
                            ];
                           header("location: http://localhost/pergByte/pages/pesquisarlivros.php");
                           mysqli_close($conexao); 
                           die();
                        }

                     }else{ // Leitor
                     
                      $_SESSION["usuario"] = [
                           "id" => $tupla["id"],
                           "nome" => $tupla["nome"],
                           "tipo" => $tupla["tipo"],
                           "dataNascimento" => $tupla["dataNascimento"],
                           "perfil" => 'leitor'
                         ];
                     header("location: http://localhost/pergByte/pages/pesquisarlivros.php");
                     mysqli_close($conexao);
                     die();
                   }
                  
            }
         }
         

      }else{
        $_SESSION["error"] = "
          <div class='bg-danger text-white w-25 mx-auto'>
             <span>Nenhum usuário encontrado</span>
          </div>
        ";
        mysqli_close($conexao);
        header("location: index.php");
        die();
      }

   }else{

      $_SESSION["error"] = "
          <div class='bg-danger text-white w-25 mx-auto'>
             <span>Falha ao preparar a consulta!</span>
           </div>
      ";
        mysqli_close($conexao);
        header("location: index.php");
        die();
   }

 ?>