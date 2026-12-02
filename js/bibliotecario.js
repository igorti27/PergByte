
$(document).ready(function(){

             //Parte de consulta
            $('#lupaBibliotecario').click(function(evento) {

                  evento.preventDefault();

                $.ajax({
                    url: '../php/forms/busca/campobuscabibliotecarios.php', // qual script no servidor irá processar a requisição
                    type: 'POST',
                    dataType: 'json', // Informa ao Servidor qual tipo de dado eu quero que ele retorne para mim
                    data: {
                        pesquisaBibliotecarios: $('#pesquisaBibliotecarios').val() 
                    },
                    beforeSend: function() {
                        $('#respostas').html("");
                        $('#spinner').toggleClass('d-none'); // mostra o spinner
                    },
                    success: function(resposta) {
                        if (resposta.error == true) {
                           // exibe a resposta do servidor
                           //Mensagem de error caso ocorra algo inválido no campo
                           Toastify({
                             text: resposta.msg,
                             gravity: "top",
                             close: true,
                             position: "center",
                             style: {
                               background: "red",
                               color: "white",
                             } 
                           }).showToast();

                        } else {

                            //Limpa a div de resposta e depois insere a nova consulta

                            $("#respostas").html("");
                            $("#respostas").html(resposta.msg);

                        }
                        // resposta com sucesso
                    },
                    error: function() {

                        Toastify({
                           text: "Falha ao tentar enviar a requisição!",
                           gravity: "top",
                           close: true,
                           position: "center",
                           style: {
                             background: "red",
                             color: "white",
                           }
                        }).showToast();
                        
                    },
                    complete: function() {
                        $('#spinner').toggleClass('d-none'); // esconde o spinner
                        
                    }
                });
            });
            // Fim da parte de consulta
    


            //Parte de cadastro
            $('#btnCadastroBibliotecario').click(function(evento){

                evento.preventDefault();

                let botaoClickCadastroBibliotecario = $(this); // Captura o modal que está associado ao botão
                let modalCadastroBibliotecario = botaoClickCadastroBibliotecario.closest(".modal"); //Sobe até o modal de cadastro

                $.ajax({

                     url: "../php/forms/cadastros/cadastrobibliotecario.php",
                     type: 'POST',
                     dataType: 'json',
                     data: {

                        nomeCadastroBibliotecario: $('#nomeCadastroBibliotecario').val(),
                        cpfCadastroBibliotecario: $('#cpfCadastroBibliotecario').val(),
                        emailCadastroBibliotecario: $('#emailCadastroBibliotecario').val(),
                        senhaCadastroBibliotecario: $('#senhaCadastroBibliotecario').val(),
                        confirmacaoSenhaCadastroBibliotecario: $('#confirmacaoSenhaCadastroBibliotecario').val(),
                        dataAdmissaoCadastroBibliotecario: $("#dataAdmissaoCadastroBibliotecario").val(),
                        dataEgressoCadastroBibliotecario: $("#dataEgressoCadastroBibliotecario").val(),
                        cargoCadastroBibliotecario: $("input[name='cargo']:checked").val() || "",

                        //Imagem

                         
                     },
                     beforeSend: function(){


                     },
                     success: function(resposta){

                         $("#notificacaoErrorNomeBibliotecario").text("");
                         $("#notificacaoErrorCPFBibliotecario").text("");
                         $("#notificacaoErrorEmailBibliotecario").text("");
                         $("#notificacaoErrorSenhaBibliotecario").text("");
                         $("#notificacaoErrorConfirmacaoSenhaBibliotecario").text("");
                         $("#notificacaoErrorDataAdmissaoBibliotecario").text("");
                         $("#notificacaoErrorDataEgressoBibliotecario").text("");
                         $("#notificacaoErrorImagemBibliotecario").text("");
                         $("#notificacaoErrorCargoBibliotecario").text("");
                         
                          if(resposta.error == true){

                             if(resposta.campo == "notificacaoErrorNomeBibliotecario"){

                                  $("#notificacaoErrorNomeBibliotecario").text(resposta.msg);

                             }

                             if(resposta.campo == "notificacaoErrorCPFBibliotecario"){

                                  $("#notificacaoErrorCPFBibliotecario").text(resposta.msg);
 
                             }
 
                            if(resposta.campo == "notificacaoErrorEmailBibliotecario"){
                               
                                 $("#notificacaoErrorEmailBibliotecario").text(resposta.msg);

                            }

                           
                            if(resposta.campo == "notificacaoErrorSenhaBibliotecario"){
                               
                                 $("#notificacaoErrorSenhaBibliotecario").text(resposta.msg);

                            }


                            if(resposta.campo == "notificacaoErrorConfirmacaoSenhaBibliotecario"){
                               
                                 $("#notificacaoErrorConfirmacaoSenhaBibliotecario").text(resposta.msg);

                            }

                            if(resposta.campo == "notificacaoErrorImagemBibliotecario"){
                               
                                 $("#notificacaoErrorImagemBibliotecario").text(resposta.msg);

                            }

                             if(resposta.campo == "notificacaoErrorDataAdmissaoBibliotecario"){
    
                                $("#notificacaoErrorDataAdmissaoBibliotecario").text(resposta.msg);
                             }

                             if(resposta.campo == "notificacaoErrorDataEgressoBibliotecario"){
                                $("#notificacaoErrorDataEgressoBibliotecario").text(resposta.msg);

                             }
                             if(resposta.campo == "notificacaoErrorCargoBibliotecario"){
                                $("#notificacaoErrorCargoBibliotecario").text(resposta.msg);
                             }

                            if(resposta.campo == "notificacaoErrorBibliotecario"){
                               
                                 Toastify({

                                  text: resposta.msg,
                                  gravity: "top",
                                  close: true,
                                  position: "center",
                                  style: {
                                    background: "red",
                                    color: "white",
                                  }
                                }).showToast();
                           }
                              
                          }else{

                            $("#nomeCadastroBibliotecario").val("");
                            $("#emailCadastroBibliotecario").val("");
                            $("#cpfCadastroBibliotecario").val("");
                            $("#senhaCadastroBibliotecario").val("");
                            $("#confirmacaoSenhaCadastroBibliotecario").val("");
                            $("#dataAdmissaoCadastroBibliotecario").val("");
                            $("#dataEgressoCadastroBibliotecario").val("");
                            $("input[name='cargo']").prop("disabled",true);
                            //Imagem

                             Toastify({
                                text: resposta.msg,
                                gravity: "top",
                                close: true,
                                position: "center",
                                style: {
                                    background: "green",
                                    color: "white",
                                },

                             }).showToast();

                             modalCadastroBibliotecario.find("[data-bs-dismiss='modal']").click();
                              // executa o botão de fechamento ("Cancelar")
                          }
                        
                     },
                     error: function(){

                          Toastify({

                             text: "Falha ao tentar enviar a requisição!",
                             gravity: "top",
                             close: true,
                             position: "center",
                             style: {
                                background: "red",
                                color: "white",
                             }


                          }).showToast();
                     },
                    complete: function(){
                         

                    }

                 });

            });
            //Fim da parte de cadastro


               //$(document) -> leitura documento, por ser dinâmico, é possível que apenas $(".btnSal...")  gere bug
               // O mesmo vale para excluir
               //Parte de Edicao
                $(document).on('click','.btnSalvarAlteracoesBibliotecario', function(evento){

                     evento.preventDefault();

                     let botaoClickEdicaoBibliotecario = $(this); // Captura o modal que está associado ao botão

                     let modalEdicaoBibliotecario = botaoClickEdicaoBibliotecario.closest(".modal"); //Sobe até o inicio do card

                     
                     let id = modalEdicaoBibliotecario.find("input[name='idEdicaoBibliotecario']").val();
                     let nome = modalEdicaoBibliotecario.find("input[name='nomeEdicaoBibliotecario']").val();
                     let email = modalEdicaoBibliotecario.find("input[name='emailEdicaoBibliotecario']").val();
                     let cpf = modalEdicaoBibliotecario.find("input[name='cpfEdicaoBibliotecario']").val();
                     let senha = modalEdicaoBibliotecario.find("input[name='senhaEdicaoBibliotecario']").val();
                     let confirmacaoSenha = modalEdicaoBibliotecario.find("input[name='confirmacaoSenhaEdicaoBibliotecario]").val();
                     let dataAdmissao = modalEdicaoBibliotecario.find("input[name='dataAdmissaoEdicaoBibliotecario'").val();
                     let dataEgresso = modalEdicaoBibliotecario.find("input[name='dataAdmissaoEdicaoBibliotecario'").val();
                     let cargo = modalEdicaoBibliotecario.find("input[name='cargo']:checked").val() || "";
                     //Imagem

                     $.ajax({

                         url: "../php/forms/edicoes/edicaoBibliotecario.php",
                         type: "POST",
                         dataType: "json",
                         data: {

                              // find() desse a arvore do modal ate achar os inputs com esses names e val() pega esses valores

                               idEdicaoBibliotecario: id,
                               nomeEdicaoBibliotecario: nome,
                               emailEdicaoBibliotecario: email,
                               cpfEdicaoBibliotecario: cpf,
                               senhaEdicaoBibliotecario: senha,
                               confirmacaoSenhaEdicaoBibliotecario: confirmacaoSenha,
                               dataNascimentoEdicaoBibliotecario: dataNascimento,
                               //Imagem

                         },

                         beforeSend: function(){
                            botaoClickEdicaoBibliotecario.prop('disabled',true); //Impedindo doubleClick;
                         },

                         success: function(resposta){

                            //Limpeza dos <span></span>

                             $(modalEdicaoBibliotecario).on("hidden.bs.modal show.bs.modal",function(){
                                         
                                         $(document.getElementById("notificacaoErrorEdicaoNomeBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoCPFBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoEmailBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoIdBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoSenhaBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoConfirmacaoSenhaBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoDataAdmissaoBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoDataEgressoBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoImagemBibliotecario" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoCargoBibliotecario" + id)).text("");

                                         // Imagem 
                                         

                                         //one() -> Anexe um manipulador a um evento para os elementos.
                                         //  O manipulador é executado no máximo uma vez por elemento por tipo de evento.
                                        
                                         // .one( eventos [, dados ], manipulador )
                                         //           |                     |
                                         // Assim que ocorrer esse evento, ocorra isto
                            });


                        if(resposta.error == true){
                         
                             if(resposta.campo == "notificacaoErrorEdicaoNomeBibliotecario"){

                                  $(document.getElementById("notificacaoErrorEdicaoNomeBibliotecario" + id)).text(resposta.msg);

                             } else if(resposta.campo == "notificacaoErrorEdicaoCPF"){

                                  $(document.getElementById("notificacaoErrorEdicaoCPFBibliotecario" + id)).text(resposta.msg);
 
                             }else if(resposta.campo == "notificacaoErrorEdicaoEmailL"){
                               
                                 $(document.getElementById("notificacaoErrorEdicaoEmailBibliotecario" + id)).text(resposta.msg);

                            }else if(resposta.campo == "notificacaoErrorEdicaoIdBibliotecario"){

                              $(document.getElementById("notificacaoErrorEdicaoIdBibliotecario" + id)).text(resposta.msg);

                            }else if(resposta.campo =="notificacaoErrorEdicaoDataAdmissao"){

                              $(document.getElementById("notificacaoErrorEdicaoDataAdmissaoBibliotecario" + id)).text(resposta.msg);
                           
                            }else if(resposta.campo == "notificacaoErrorEdicaoSenha"){

                              $(document.getElementById("notificacaoErrorEdicaoSenhaBibliotecario" + id)).text(resposta.msg);


                            }else if(resposta.campo == "notificacaoErrorEdicaoConfirmacaoSenha"){

                              $(document.getElementById("notificacaoErrorEdicaoSenhaBibliotecario" + id)).text(resposta.msg);
                           
                            }else if(resposta.campo =="notificacaoErrorEdicaoDataEgressoBibliotecario"){
                                                             
                              $(document.getElementById("notificacaoErrorEdicaoDataEgressoBibliotecario" + id)).text(resposta.msg);


                            }else if(resposta.campo =="notificacaoErrorEdicaoCargoBibliotecario"){

                              $(document.getElementById("notificacaoErrorEdicaoCargoBibliotecario" + id)).text(resposta.msg);

                            }else{

                                 Toastify({

                                  text: resposta.msg,
                                  gravity: "top",
                                  close: true,
                                  position: "center",
                                  style: {
                                    background: "red",
                                    color: "white",
                                  }
                                }).showToast();
                            }


                           

                        }else{

                            Toastify({
                                 text: resposta.msg,
                                  gravity: "top",
                                  close: true,
                                  position: "center",
                                  style: {
                                    background: "green",
                                    color: "white",
                                  }
                             }).showToast()

                            //Tratamento dos novss dados

                            let nomeLimpo = nome.trim();
                            let nacBibliotecario  = email.trim() 
                            let descBibliotecario = cpf.trim() =


                               //campos Card mostrado
                              $("#nomeBibliotecarioCard" + id).text(nomeLimpo);
                              $("#emailBibliotecarioCard" + id).html("<strong>email: </strong>" + nacBibliotecario);

                             // campos Modal de informaçẽs
                              $("#nomeBibliotecarioInfo" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                              $("#emailBibliotecarioInfo" + id).html("<strong>email:</strong> " + nacBibliotecario);
                              $("#cpfBibliotecarioInfo" + id).html("<strong>Descrição:</strong> " + descBibliotecario);

                            // campos modal de excluir
                             $("#nomeBibliotecarioExclusao" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                             $("#emailBibliotecarioExclusao" + id).html("<strong>email:</strong> " + nacBibliotecario);
                             $("#cpfBibliotecarioExclusao" + id).html("<strong>Descrição:</strong> " + descBibliotecario);

                            //campos do modal de edição
                              modalEdicaoBibliotecario.find("input[name='nomeEdicaoBibliotecario']").val(nomeLimpo);
                              modalEdicaoBibliotecario.find("input[name='emailEdicaoBibliotecario']").val(nacBibliotecario);
                              modalEdicaoBibliotecario.find("textarea[name='cpfEdicaoBibliotecario']").val(descBibliotecario);

                            //Ativa o botão "Cancelar", fechando o modal
                            modalEdicaoBibliotecario.find("[data-bs-dismiss='modal']").first().click();

                            // first() -> Dado um objeto jQuery que representa um conjunto de elementos DOM, 
                            // o .first()método constrói um novo objeto jQuery a partir do primeiro elemento nesse conjunto
                            // no btn garente que ele ocorra, ignorando o outro botão
                            

                         }
                        },

                         error: function(){

                            Toastify({

                             text: "Falha ao tentar enviar a requisição!",
                             gravity: "top",
                             close: true,
                             position: "center",
                             style: {
                                background: "red",
                                color: "white",
                             },
                            }).showToast();

                        },

                         complete: function(){ 
                           botaoClickEdicaoBibliotecario.prop('disabled',false);
                         }
                     });

                 });
                 // FIm da parte de edição

                 // Parte de exclusão
                $(document).on('click','.btnExcluirBibliotecario',function(evento){

                    evento.preventDefault();

                    let botaoClickExclusaoBibliotecario = $(this); //captura o modal associado ao botão

                    let modalExclusaoBibliotecario = botaoClickExclusaoBibliotecario.closest(".modal"); //Subimos para o modal de exclusão

                    let idCriptografadoBibliotecario = modalExclusaoBibliotecario.find("input[name='idExclusaoBibliotecario']").val(); //Desce a arvóre do modal até a achar o input com esse name

                    let exclusaoOcorreu = false;

                    $.ajax({

                          url: "../php/forms/exclusoes/exclusaoBibliotecario.php",
                          type: "POST",
                          dataType: 'json',
                          data:{

                               idExclusaoBibliotecario: idCriptografadoBibliotecario
                          },
                          beforeSend: function(){
                              
                             botaoClickExclusaoBibliotecario.prop('disabled',true);

                          },
                          success: function(resposta){

                            if(resposta.error == true){

                                Toastify({
                                text: resposta.msg,
                                gravity: "top",
                                close: true,
                                position: "center",
                                style: {
                                    background: "red",
                                    color: "white",
                                },

                                }).showToast();

                                $(modalExclusaoBibliotecario).find("[data-bs-dismiss='modal']").first().click();


                            }else{

                                 

                                if(resposta.campo === "notificacaoSucessoBibliotecario"){

                                   let modalResposta = document.getElementById("resultadoPesquisaBibliotecario" + idCriptografadoBibliotecario);
                                   let modalEdicao = document.getElementById("edicaoBibliotecario" + idCriptografadoBibliotecario);
                                   let modalExclusao = document.getElementById("exclusaoBibliotecario" + idCriptografadoBibliotecario);
                                   let modalInformacao = document.getElementById("informacaoBibliotecario" + idCriptografadoBibliotecario);
                            
                                   //Prepara o navegador para ouvir esse evento
                                   $(modalExclusaoBibliotecario).one("hidden.bs.modal",function(){
                                         
                                         modalResposta?.remove();
                                         modalEdicao?.remove();
                                         modalInformacao?.remove();
                                         modalExclusao?.remove();


                                         //Semelhante ao operador ternário

                                         // Modal?.remove
                                         // Se modal existir, executa o remove
                                         // Se não, passa para o próximo teste

                                         //one() -> Anexe um manipulador a um evento para os elementos.
                                         //  O manipulador é executado no máximo uma vez por elemento por tipo de evento.
                                        
                                         // .one( eventos [, dados ], manipulador )
                                         //           |                     |
                                         // Assim que ocorrer esse evento, ocorra isto
                                   });
 
                                    exclusaoOcorreu = true;

                                   $(modalExclusaoBibliotecario).find("[data-bs-dismiss='modal']").first().click();
 
                                    Toastify({

                                     text: resposta.msg,
                                     gravity: "top",
                                     close: true,
                                     position: "center",
                                     style: {
                                       background: "green",
                                       color: "white",
                                     }
  

                                    }).showToast();

                                }else{

                                    Toastify({
                                      text: resposta.msg,
                                      gravity: "top",
                                      close: true,
                                      position: "center",
                                      style: {
                                        background: "red",
                                        color: "white",
                                      }
                                    }).showToast()

                                   $(modalExclusaoBibliotecario).find("[data-bs-dismiss='modal']").first().click();


                                }
                                

                            }


                          },
                          error: function(){

                             Toastify({

                             text: "Falha ao tentar enviar a requisição!",
                             gravity: "top",
                             close: true,
                             position: "center",
                             style: {
                                background: "red",
                                color: "white",
                             }


                             }).showToast();



                          },
                          complete: function(){

                               if(!exclusaoOcorreu){
                                 botaoClickExclusaoBibliotecario.prop('disabled',false);
                               }
                          }

                    });

                });
                // fim da parte  de exclusão



});

