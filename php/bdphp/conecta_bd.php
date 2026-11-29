<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "pergbyte";

   $conexao = mysqli_connect($servidor,$usuario,$senha,$banco);
   mysqli_set_charset($conexao, "utf8mb4");
 

if($conexao){

}else{
    header("Location: http://localhost/pergByte/pages/error500.php");
}


?> 