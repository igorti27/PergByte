<?php

function validarDadosGeral($dado){

   $dado = trim($dado);
   $dado = stripslashes($dado);
   $dado = htmlspecialchars($dado, ENT_QUOTES,"UTF-8"); 
   // ENT_QUOTES -> Permite o escape de '
        
   return $dado;


}

define("CHAVE_CRIPTO","galjpwbyjsusnag");

function criptografar($data) {
    $metodo = 'AES-256-CBC';
    $chave = hash('sha256', CHAVE_CRIPTO, true);
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($metodo));
    $criptografado = openssl_encrypt((string)$data, $metodo, $chave, OPENSSL_RAW_DATA, $iv);
    return rtrim(strtr(base64_encode($iv . $criptografado), '+/', '-_'),'=');
}

function descriptografar($tokencripto) {
    $metodo = 'AES-256-CBC';
    $chave = hash('sha256', CHAVE_CRIPTO, true);
    $base64 = strtr($tokencripto, '-_', '+/');
    $base64 = str_pad($base64, strlen($base64) % 4 === 0 ? strlen($base64) : strlen($base64) + 4 - (strlen($base64) % 4), '=');
    $dados = base64_decode($base64, true);
    $ivTamanho = openssl_cipher_iv_length($metodo);
    
    if ($dados === false || strlen($dados) <= $ivTamanho) {
        return false;
    }
    
    $iv = substr($dados, 0, $ivTamanho);
    $criptografado = substr($dados, $ivTamanho);
    return openssl_decrypt($criptografado, $metodo, $chave, OPENSSL_RAW_DATA, $iv);
}


function validarCPF($cpf){

    $cpfformatado = str_replace([".","-"],"",$cpf);
    //Limpa as pontuações do CPF, (o que remover, pelo que substituir, onde substituir)

    if(strlen($cpfformatado) != 11 || preg_match('/(\d)\1{10}/',$cpfformatado)){
        // preg_math() -> Expressão usada para encontrar padroes em uma string
       // srtlen() -> Verifica o Tamanho do CPF e Se possui o formato 111.111.111-11;
      // (//) -> indicam o inicio e o fim do Regex, \d -> n de 0 a 9, () -> grupo de captura, salva o primeiro num encontrado
     // \1 -> usa o num capturado pelo grupo para comparação, {10} _-> lê se o para comparação aparece mais dez vezes. 

       return false; 
    }
     
        $d1 = 0; // Dígito 1
        $d2 = 0; // Dígito 2

        $somad1 = 0;
        $somad2 = 0;

        $j = 10;
        $k = 11;
        
        // calulo do digito 1
        for( $i = 0; $i < 9; $i++ ){  

            $d = (int) $cpfformatado[$i];

            $somad1 += $d * $j;

            $j--;
        }

        $resto1 = $somad1 % 11;

        if($resto1 >= 2){
            $d1 = 11 - $resto1;
        }else{
            $d1 = 0;
        }

        // calculo do digito 2
        for($c = 0; $c < 9; $c++){

            $d = (int) $cpfformatado[$c];

            $somad2 += $d * $k;

            $k--;
        }
        $somad2 += $d1 * $k;

        $resto2 = $somad2 % 11;

        if($resto2 >= 2){
            $d2 = 11 - $resto2;
        }else{
            $d2 = 0;
        }
        

        $d10 = (int) $cpfformatado[9];
        $d11 = (int) $cpfformatado[10];

        if($d1 == $d10 && $d2 == $d11){
           return true;
        }else{
           return false;
        }
}

function validarSenha($senha){
   
   $tamanho = (strlen($senha) >= 6 && strlen($senha) <= 10 ) ? true : false;
   $numero = preg_match('/[0-9]/',$senha);
   $letraMai = preg_match('/[A-Z]/',$senha);
   $letraMin = preg_match('/[a-z]/', $senha);
   $caracterEsp = preg_match('/[W_]/',$senha); //-> indica se possui caracteres especiais

   if($tamanho == true && $numero == true && $letraMai == true && $letraMin == true && $caracterEsp == true){
       return true; 
   }else{
      return false;
   }

}

function validarEmail($email){

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){ // Função válida a formatação do email
         return false;
    }

    $extensaoEmail = strstr($email,'@'); //strstr(), pega tudo o que está de @ em diante
    $dominio = substr($extensaoEmail,1);  //substr(), pega o que está sendo retornado de strstr e remove o @
    
   // Exemplo: nome@gmail.com(email) -> @gmail.com(extensão de email) -> gmail.com(domínio)

   if(!checkdnsrr($dominio,"MX")){ // Checa se o domínio é válido, MX(Mail Exchange) indica que são emails para validar
         return false;
   }

   return $email;

}

function validarNome($dado){
     
    $nomeLimpo = trim($dado);

    if(empty($nomeLimpo)){
         return false;
    }

    if(mb_strlen($nomeLimpo,'UTF-8') < 2 || mb_strlen($nomeLimpo,'UTF-8') > 100){
          return false;
    }

    return (bool) preg_match("/^[a-zA-ZÀ-ÿ' -]+$/u", $nomeLimpo);

   // "/ /" -> indica o início e o fim do Regex;
   // ^ $ -> Faz a verificação do início ao fim da string
   //  a-z -> permite a exitência letras minúsculas;
   // A-Z -> permite a exitência letras Maiúsculas;
   // À-ÿ -> permite a exitência que permitem acentos;
   // ' -> permite a exitência letras apóstrofo;
   // - -> permite a exitência de hífem;
   // u -> equivale a Unicode e permite interpretação de caracteres UTF-8
   //   -> o espaço no colchete permite a existência de espaços em branco no meio da String,
   // para nomes completos

}

function responder($error, $msg, $campo){

      header('Content-Type: application/json; charset=utf-8');
    
      echo json_encode(["error" => $error, "msg" => $msg, "campo" => $campo], JSON_UNESCAPED_UNICODE);
      die();

}

function opcoesSecao($conexao,$entidade){

      $opcoes = "";

      $sqlOpcoes = "SELECT id, nome FROM secao";

      $stmt = mysqli_prepare($conexao, $sqlOpcoes);

      if(!$stmt){
         responder(true,"Não foi possível preparar a consulta das opções!","notificacaoError$entidade");
      }

     $preparacao = mysqli_stmt_execute($stmt);

     if($preparacao){

        $resultado = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($resultado) > 0){

             while($tupla = mysqli_fetch_assoc($resultado)){

                $id = criptografar($tupla["id"]);
                $nome = $tupla["nome"];

                $opcoes .= "<option value='$id'>$nome</option>";

             }

        }else{
           $opcoes = "<option value=' ' selected disabled>Nenhuma opção disponível</option>";
        }

        mysqli_stmt_close($stmt);
        return $opcoes;
        
     }else{
        responder(true,"Não foi possível preparar as opções das seções","notificacaoError$entidade");
     }

}

// função pega no gitHub  @guisehnguisehn/gist:3276302
// Pesquisei como calcular, contudo não entendi muito bem 
function validar_cnpj($cnpj)
{
	$cnpj = preg_replace('/[^0-9]/', '', (string) $cnpj);
	
	// Valida tamanho
	if (strlen($cnpj) != 14)
		return false;

	// Verifica se todos os digitos são iguais
	if (preg_match('/(\d)\1{13}/', $cnpj))
		return false;	

	// Valida primeiro dígito verificador
	for ($i = 0, $j = 5, $soma = 0; $i < 12; $i++)
	{
		$soma += $cnpj[$i] * $j;
		$j = ($j == 2) ? 9 : $j - 1;
	}

	$resto = $soma % 11;

	if ($cnpj[12] != ($resto < 2 ? 0 : 11 - $resto))
		return false;

	// Valida segundo dígito verificador
	for ($i = 0, $j = 6, $soma = 0; $i < 13; $i++)
	{
		$soma += $cnpj[$i] * $j;
		$j = ($j == 2) ? 9 : $j - 1;
	}

	$resto = $soma % 11;

	return $cnpj[13] == ($resto < 2 ? 0 : 11 - $resto);
}

function validarCDD($cdd){

      $cddLimpo = trim($cdd);

    
      // ^...$ -> Verificação do inicío ao fim
      // d{3} -> Verifica se há exatos 3 dígitos
      // () -> agrupamento e com ? deixa o que está dentro opcional . e números
      // ? -> Torna o que está em parentese Opcional 

      if(!preg_match("/^\d{3}(\.\d+)?$/u",$cddLimpo)){
           return false;
      }

      return true;

}

?>