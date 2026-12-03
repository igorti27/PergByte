
$(document).ready(function(){

             //Parte de consulta
            $('#lupaEditora').click(function(evento) {

                  evento.preventDefault();


                $.ajax({
                    url: '../php/forms/busca/campobuscaeditoras.php', // qual script no servidor irá processar a requisição
                    type: 'POST',
                    dataType: 'json', // Informa ao Servidor qual tipo de dado eu quero que ele retorne para mim
                    data: {
                        pesquisaEditoras: $('#pesquisaEditoras').val()   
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
                             close: "true",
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
                           close: "true",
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
            $('#btnCadastroEditora').click(function(evento){

                evento.preventDefault();

                let botaoClickCadastroEditora = $(this); // Captura o modal que está associado ao botão
                let modalCadastroEditora = botaoClickCadastroEditora.closest(".modal"); //Sobe até o modal de cadastro

                $.ajax({

                     url: "../php/forms/cadastros/cadastroeditora.php",
                     type: 'POST',
                     dataType: 'json',
                     data: {

                        nomeCadastroEditora: $('#nomeCadastroEditora').val(),
                        cnpjCadastroEditora: $('#cnpjCadastroEditora').val(),
                        telefoneCadastroEditora: $('#telefoneCadastroEditora').val(),
                        emailCadastroEditora: $('#emailCadastroEditora').val(),
                        enderecoCadastroEditora: $('#emailCadastroEditora').val(),
                         
                     },
                     beforeSend: function(){


                     },
                     success: function(resposta){

                         $("#notificacaoErrorNomeEditora").text("");
                         $("#notificacaoErrorcnpjEditora").text("");
                         $("#notificacaoErrortelefoneEditora").text("");
                         $("#notificacaoErrorenderecoEditora").text("");
                         $("#notificacaoErroremailEditora").text("");
                         
                          if(resposta.error == true){

                             if(resposta.campo == "notificacaoErrorNomeEditora"){

                                  $("#notificacaoErrorNomeEditora").text(resposta.msg);

                             }

                             if(resposta.campo == "notificacaoErrorcnpjEditora"){

                                  $("#notificacaoErrorcnpjEditora").text(resposta.msg);
 
                             }
 
                            if(resposta.campo == "notificacaoErrortelefoneEditora"){
                               
                                 $("#notificacaoErrortelefoneEditora").text(resposta.msg);

                            }

                            if(resposta.campo == "notificacaoErrorenderecoEditora"){
                               
                                 $("#notificacaoErrorenderecoEditora").text(resposta.msg);


                            }

                            if(resposta.campo == "notificacaoErroremailEditora"){
                               $("#notificacaoErroremailEditora").text(resposta.msg);
                            }

                            if(resposta.campo == "notificacaoErrorEditora"){

                                
                                 Toastify({

                                  text: resposta.msg,
                                  gravity: "top",
                                  close: "true",
                                  position: "center",
                                  style: {
                                    background: "red",
                                    color: "white",
                                  }
                                }).showToast();



                           }
                              
                          }else{

                            $("#nomeCadastroEditora").val("");
                            $("#telefoneCadastroEditora").val("");
                            $("#cnpjCadastroEditora").val("");
                            $("#enderecoCadastroEditora").val("");
                            $("#emailCadastroEditora").val("");

                             Toastify({
                                text: resposta.msg,
                                gravity: "top",
                                close: "true",
                                position: "center",
                                style: {
                                    background: "green",
                                    color: "white",
                                },

                             }).showToast();

                             modalCadastroEditora.find("[data-bs-dismiss='modal']").click();
                              // executa o botão de fechamento ("Cancelar")
                          }
                        
                     },
                     error: function(){

                          Toastify({

                             text: "Falha ao tentar enviar a requisição!",
                             gravity: "top",
                             close: "true",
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
                $(document).on('click','.btnSalvarAlteracoesEditora', function(evento){

                     evento.preventDefault();

                     let botaoClickEdicaoEditora = $(this); // Captura o modal que está associado ao botão

                     let modalEdicaoEditora = botaoClickEdicaoEditora.closest(".modal"); //Sobe até o inicio do card

                     
                     let id = modalEdicaoEditora.find("input[name='idEdicaoEditora']").val();
                     let nome = modalEdicaoEditora.find("input[name='nomeEdicaoEditora']").val();
                     let telefone = modalEdicaoEditora.find("input[name='telefoneEdicaoEditora']").val();
                     let cnpj = modalEdicaoEditora.find("input[name='cnpjEdicaoEditora']").val();
                     let email = modalEdicaoEditora.find("input[name='emailEdicaoEditora']").val();
                     let endereco = modalEdicaoEditora.find("input[name='enederecoEdicaoEditora'").val()

                     $.ajax({

                         url: "../php/forms/edicoes/edicaoeditora.php",
                         type: "POST",
                         dataType: "json",
                         data: {

                              // find() desse a arvore do modal ate achar os inputs com esses names e val() pega esses valores

                               idEdicaoEditora: id,
                               nomeEdicaoEditora: nome,
                               telefoneEdicaoEditora: telefone,
                               cnpjEdicaoEditora: cnpj,
                               emailEdicaoEditora: email,
                               enderecoEdicaoEditora: endereco,

                         },

                         beforeSend: function(){
                            botaoClickEdicaoEditora.prop('disabled',true); //Impedindo doubleClick;
                         },

                         success: function(resposta){

                            //Limpeza dos <span></span>

                             $(modalEdicaoEditora).on("hidden.bs.modal show.bs.modal",function(){
                                         
                                         $(document.getElementById("notificacaoErrorEdicaoNomeEditora" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoCNPJEditora" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoTelefoneEditora" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoIdEditora" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoEmailEditora" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoEnderecoEditora" + id)).text("");
                                         


                                         //one() -> Anexe um manipulador a um evento para os elementos.
                                         //  O manipulador é executado no máximo uma vez por elemento por tipo de evento.
                                        
                                         // .one( eventos [, dados ], manipulador )
                                         //           |                     |
                                         // Assim que ocorrer esse evento, ocorra isto
                            });


                        if(resposta.error == true){
                         
                             if(resposta.campo == "notificacaoErrorEdicaoNomeEditora"){

                                  $(document.getElementById("notificacaoErrorEdicaoNomeEditora" + id)).text(resposta.msg);

                             } else if(resposta.campo == "notificacaoErrorEdicaocnpjEditora"){

                                $(document.getElementById("notificacaoErrorEdicaocnpjEditora" + id)).text(resposta.msg);
 
                             }else if(resposta.campo == "notificacaoErrorEdicaotelefoneEditora"){
                               
                                 $(document.getElementById("notificacaoErrorEdicaotelefoneEditora" + id)).text(resposta.msg);

                            }else if(resposta.campo == "notificacaoErrorEdicaoIdEditora"){

                                 $(document.getElementById("notificacaoErrorEdicaoIdEditora" + id)).text(resposta.msg);

                            }else if(resposta.campo == "notificacaoErrorEdicaoemailEditora"){

                            }else{

                                 Toastify({

                                  text: resposta.msg,
                                  gravity: "top",
                                  close: "true",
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
                                  close: "true",
                                  position: "center",
                                  style: {
                                    background: "green",
                                    color: "white",
                                  }
                             }).showToast()

                            //Tratamento dos novss dados

                            let nomeLimpo = nome.trim();
                            let nacEditora  = telefone.trim() === "" ? "-" : telefone.trim();
                            let descEditora = cnpj.trim() === "" ? "-" : cnpj.trim();


                               //campos Card mostrado
                              $("#nomeEditoraCard" + id).text(nomeLimpo);
                              $("#telefoneEditoraCard" + id).html("<strong>telefone: </strong>" + nacEditora);

                             // campos Modal de informaçẽs
                              $("#nomeEditoraInfo" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                              $("#telefoneEditoraInfo" + id).html("<strong>telefone:</strong> " + nacEditora);
                              $("#cnpjEditoraInfo" + id).html("<strong>Descrição:</strong> " + descEditora);

                            // campos modal de excluir
                             $("#nomeEditoraExclusao" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                             $("#telefoneEditoraExclusao" + id).html("<strong>telefone:</strong> " + nacEditora);
                             $("#cnpjEditoraExclusao" + id).html("<strong>Descrição:</strong> " + descEditora);

                            //campos do modal de edição
                              modalEdicaoEditora.find("input[name='nomeEdicaoEditora']").val(nomeLimpo);
                              modalEdicaoEditora.find("input[name='telefoneEdicaoEditora']").val(nacEditora);
                              modalEdicaoEditora.find("textarea[name='cnpjEdicaoEditora']").val(descEditora);

                            //Ativa o botão "Cancelar", fechando o modal
                            modalEdicaoEditora.find("[data-bs-dismiss='modal']").first().click();

                            // first() -> Dado um objeto jQuery que representa um conjunto de elementos DOM, 
                            // o .first()método constrói um novo objeto jQuery a partir do primeiro elemento nesse conjunto
                            // no btn garente que ele ocorra, ignorando o outro botão
                            

                         }
                        },

                         error: function(){

                            Toastify({

                             text: "Falha ao tentar enviar a requisição!",
                             gravity: "top",
                             close: "true",
                             position: "center",
                             style: {
                                background: "red",
                                color: "white",
                             },
                            }).showToast();

                        },

                         complete: function(){ 
                           botaoClickEdicaoEditora.prop('disabled',false);
                         }
                     });

                 });
                 // FIm da parte de edição

                 // Parte de exclusão
                $(document).on('click','.btnExcluirEditora',function(evento){

                    evento.preventDefault();

                    let botaoClickExclusaoEditora = $(this); //captura o modal associado ao botão

                    let modalExclusaoEditora = botaoClickExclusaoEditora.closest(".modal"); //Subimos para o modal de exclusão

                    let idCriptografadoEditora = modalExclusaoEditora.find("input[name='idExclusaoEditora']").val(); //Desce a arvóre do modal até a achar o input com esse name

                    let exclusaoOcorreu = false;

                    $.ajax({

                          url: "../php/forms/exclusoes/exclusaoeditora.php",
                          type: "POST",
                          dataType: 'json',
                          data:{

                               idExclusaoEditora: idCriptografadoEditora
                          },
                          beforeSend: function(){
                              
                             botaoClickExclusaoEditora.prop('disabled',true);

                          },
                          success: function(resposta){

                            if(resposta.error == true){

                                Toastify({
                                text: resposta.msg,
                                gravity: "top",
                                close: "true",
                                position: "center",
                                style: {
                                    background: "red",
                                    color: "white",
                                },

                                }).showToast();

                                $(modalExclusaoEditora).find("[data-bs-dismiss='modal']").first().click();


                            }else{

                                 

                                if(resposta.campo === "notificacaoSucessoEditora"){

                                   let modalResposta = document.getElementById("resultadoPesquisaEditora" + idCriptografadoEditora);
                                   let modalEdicao = document.getElementById("edicaoEditora" + idCriptografadoEditora);
                                   let modalExclusao = document.getElementById("exclusaoEditora" + idCriptografadoEditora);
                                   let modalInformacao = document.getElementById("informacaoEditora" + idCriptografadoEditora);
                            
                                   //Prepara o navegador para ouvir esse evento
                                   $(modalExclusaoEditora).one("hidden.bs.modal",function(){
                                         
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

                                   $(modalExclusaoEditora).find("[data-bs-dismiss='modal']").first().click();
 
                                    Toastify({

                                     text: resposta.msg,
                                     gravity: "top",
                                     close: "true",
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
                                      close: "true",
                                      position: "center",
                                      style: {
                                        background: "red",
                                        color: "white",
                                      }
                                    }).showToast()

                                   $(modalExclusaoEditora).find("[data-bs-dismiss='modal']").first().click();


                                }
                                

                            }


                          },
                          error: function(){

                             Toastify({

                             text: "Falha ao tentar enviar a requisição!",
                             gravity: "top",
                             close: "true",
                             position: "center",
                             style: {
                                background: "red",
                                color: "white",
                             }


                             }).showToast();



                          },
                          complete: function(){

                               if(!exclusaoOcorreu){
                                 botaoClickExclusaoEditora.prop('disabled',false);
                               }
                          }

                    });

                });
                // fim da parte  de exclusão



});

