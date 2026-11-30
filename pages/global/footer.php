     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
     <script src="/pergByte/js/jsGlobal/jquery-4.0.0.js"></script>
     <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
     <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
     <script src="/pergByte/js/jsGlobal/scripts.js"></script> <!--Interatividade do botão de três linhas-->
     <script src="/pergByte/js/jsGlobal/atualizarTemas.js"></script>
     <script src="/pergByte/js/jsGlobal/impedirpropagacaoeventos.js"></script>
     <script src="/pergByte/js/login.js"></script>
     <script src="/pergByte/js/logout.js"></script>

     <?php 
        if($_SESSION["usuario"]["perfil"] == "bibliotecarioAdministrador" || $_SESSION["usuario"]["perfil"] == "bibliotecarioComum"){
     ?>
     <script src="/pergByte/js/autor.js"></script>
     <script src="/pergByte/js/estante.js"></script>
     <script src="/pergByte/js/editora.js"></script>
     <script src="/pergByte/js/secao.js"></script>
     <script src="/pergByte/js/classificacao.js"></script>

     <?php 
      if($_SESSION["usuario"]["perfil"] == "bibliotecarioAdministrador"){
     ?>
     <script src="/pergByte/js/bibliotecario.js"></script>
     <?php 
      }
     ?>

     <script src="/pergByte/js/leitor.js"></script>
     
    <?php 
      }
    ?>


    </body>
</html>