
$(document).ready(function(){

             //Parte de consulta
            $('#lupaEstante').click(function(evento) {

                  evento.preventDefault();


                $.ajax({
                    url: '../php/forms/busca/campobuscaestantes.php', // qual script no servidor irá processar a requisição
                    type: 'POST',
                    dataType: 'json', // Informa ao Servidor qual tipo de dado eu quero que ele retorne para mim
                    data: {
                        pesquisaEstantes: $('#pesquisaEstantes').val()   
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
            $('#btnCadastroEstante').click(function(evento){

                evento.preventDefault();

                let botaoClickCadastroEstante = $(this); // Captura o modal que está associado ao botão
                let modalCadastroEstante = botaoClickCadastroEstante.closest(".modal"); //Sobe até o modal de cadastro

                $.ajax({

                     url: "../php/forms/cadastros/cadastroEstante.php",
                     type: 'POST',
                     dataType: 'json',
                     data: {

                        IdentificacaoCadastroEstante: $('#IdentificacaoCadastroEstante').val(),
                        descricaoCadastroEstante: $('#descricaoCadastroEstante').val(),
                        localizacaoCadastroEstante: $('#localizacaoCadastroEstante').val(),
                        secaoCadastroEstante: $('#secaoCadastroEstante').val()
                         
                     },
                     beforeSend: function(){


                     },
                     success: function(resposta){

                         $("#notificacaoErrorIdentificacaoEstante").text("");
                         $("#notificacaoErrorDescricaoEstante").text("");
                         $("#notificacaoErrorlocalizacaoEstante").text("");
                         $("#notificacaoErrorSecaoEstante").text("");
                        
                         
                          if(resposta.error == true){

                             if(resposta.campo == "notificacaoErrorIdentificacaoEstante"){

                                  $("#notificacaoErrorIdentificacaoEstante").text(resposta.msg);

                             }

                             if(resposta.campo == "notificacaoErrorDescricaoEstante"){

                                  $("#notificacaoErrorDescricaoEstante").text(resposta.msg);
 
                             }
 
                            if(resposta.campo == "notificacaoErrorlocalizacaoEstante"){
                               
                                 $("#notificacaoErrorLocalizacaoEstante").text(resposta.msg);

                            }

                            if(resposta.campo == "notificacaoErrorSecaoEstante"){
                                 $("#notificacaoErrorSecaoEstante").text(resposta.msg);
                            }

                            if(resposta.campo == "notificacaoErrorEstante"){

                                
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

                            $("#IdentificacaoCadastroEstante").val("");
                            $("#localizacaoCadastroEstante").val("");
                            $("#descricaoCadastroEstante").val("");
                            $("#secaoCadastroEstante").val("");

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

                             modalCadastroEstante.find("[data-bs-dismiss='modal']").click();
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
                $(document).on('click','.btnSalvarAlteracoesEstantes', function(evento){

                     evento.preventDefault();

                     let botaoClickEdicaoEstante = $(this); // Captura o modal que está associado ao botão

                     let modalEdicaoEstante = botaoClickEdicaoEstante.closest(".modal"); //Sobe até o inicio do card

                     
                     let id = modalEdicaoEstante.find("input[name='idEdicaoEstante']").val();
                     let Identificacao = modalEdicaoEstante.find("input[name='IdentificacaoEdicaoEstante']").val();
                     let localizacao = modalEdicaoEstante.find("input[name='localizacaoEdicaoEstante']").val();
                     let descricao = modalEdicaoEstante.find("textarea[name='descricaoEdicaoEstante']").val();
                     let secao = modalEdicaoEstante.find("input[name='']").val();
                     $.ajax({

                         url: "../php/forms/edicoes/edicaoEstante.php",
                         type: "POST",
                         dataType: "json",
                         data: {

                              // find() desse a arvore do modal ate achar os inputs com esses names e val() pega esses valores

                               idEdicaoEstante: id,
                               IdentificacaoEdicaoEstante: Identificacao,
                               localizacaoEdicaoEstante: localizacao,
                               descricaoEdicaoEstante: descricao,

                         },

                         beforeSend: function(){
                            botaoClickEdicaoEstante.prop('disabled',true); //Impedindo doubleClick;
                         },

                         success: function(resposta){

                            //Limpeza dos <span></span>

                             $(modalEdicaoEstante).on("hidden.bs.modal show.bs.modal",function(){
                                         
                                         $(document.getElementById("notificacaoErrorEdicaoIdentificacaoEstante" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoDescricaoEstante" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaolocalizacaoEstante" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoIdEstante" + id)).text(" ");
                                         

                                         //one() -> Anexe um manipulador a um evento para os elementos.
                                         //  O manipulador é executado no máximo uma vez por elemento por tipo de evento.
                                        
                                         // .one( eventos [, dados ], manipulador )
                                         //           |                     |
                                         // Assim que ocorrer esse evento, ocorra isto
                            });


                        if(resposta.error == true){
                         
                             if(resposta.campo == "notificacaoErrorEdicaoIdentificacaoEstante"){

                                  $(document.getElementById("notificacaoErrorEdicaoIdentificacaoEstante" + id)).text(resposta.msg);

                             } else if(resposta.campo == "notificacaoErrorEdicaoDescricaoEstante"){

                                  $(document.getElementById("notificacaoErrorEdicaoDescricaoEstante" + id)).text(resposta.msg);
 
                             }else if(resposta.campo == "notificacaoErrorEdicaolocalizacaoEstante"){
                               
                                 $(document.getElementById("notificacaoErrorEdicaolocalizacaoEstante" + id)).text(resposta.msg);

                            }else if(resposta.campo == "notificacaoErrorEdicaoIdEstante"){
                                $(document.getElementById("notificacaoErrorEdicaoIdEstante" + id)).text(resposta.msg);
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

                            let IdentificacaoLimpo = Identificacao.trim();
                            let nacEstante  = localizacao.trim() === "" ? "-" : localizacao.trim();
                            let descEstante = descricao.trim() === "" ? "-" : descricao.trim();


                               //campos Card mostrado
                              $("#IdentificacaoEstanteCard" + id).text(IdentificacaoLimpo);
                              $("#localizacaoEstanteCard" + id).html("<strong>localizacao: </strong>" + nacEstante);

                             // campos Modal de informaçẽs
                              $("#IdentificacaoEstanteInfo" + id).html("<strong>Identificacao:</strong> " + IdentificacaoLimpo);
                              $("#localizacaoEstanteInfo" + id).html("<strong>localizacao:</strong> " + nacEstante);
                              $("#descricaoEstanteInfo" + id).html("<strong>Descrição:</strong> " + descEstante);

                            // campos modal de excluir
                             $("#IdentificacaoEstanteExclusao" + id).html("<strong>Identificacao:</strong> " + IdentificacaoLimpo);
                             $("#localizacaoEstanteExclusao" + id).html("<strong>localizacao:</strong> " + nacEstante);
                             $("#descricaoEstanteExclusao" + id).html("<strong>Descrição:</strong> " + descEstante);

                            //campos do modal de edição
                              modalEdicaoEstante.find("input[name='IdentificacaoEdicaoEstante']").val(IdentificacaoLimpo);
                              modalEdicaoEstante.find("input[name='localizacaoEdicaoEstante']").val(nacEstante);
                              modalEdicaoEstante.find("textarea[name='descricaoEdicaoEstante']").val(descEstante);

                            //Ativa o botão "Cancelar", fechando o modal
                            modalEdicaoEstante.find("[data-bs-dismiss='modal']").first().click();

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
                           botaoClickEdicaoEstante.prop('disabled',false);
                         }
                     });

                 });
                 // FIm da parte de edição

                 // Parte de exclusão
                $(document).on('click','.btnExcluirEstante',function(evento){

                    evento.preventDefault();

                    let botaoClickExclusaoEstante = $(this); //captura o modal associado ao botão

                    let modalExclusaoEstante = botaoClickExclusaoEstante.closest(".modal"); //Subimos para o modal de exclusão

                    let idCriptografadoEstante = modalExclusaoEstante.find("input[name='idExclusaoEstante']").val(); //Desce a arvóre do modal até a achar o input com esse name

                    let exclusaoOcorreu = false;

                    $.ajax({

                          url: "../php/forms/exclusoes/exclusaoEstante.php",
                          type: "POST",
                          dataType: 'json',
                          data:{

                               idExclusaoEstante: idCriptografadoEstante
                          },
                          beforeSend: function(){
                              
                             botaoClickExclusaoEstante.prop('disabled',true);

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

                                $(modalExclusaoEstante).find("[data-bs-dismiss='modal']").first().click();


                            }else{

                                 

                                if(resposta.campo === "notificacaoSucessoEstante"){

                                   let modalResposta = document.getElementById("resultadoPesquisaEstante" + idCriptografadoEstante);
                                   let modalEdicao = document.getElementById("edicaoEstante" + idCriptografadoEstante);
                                   let modalExclusao = document.getElementById("exclusaoEstante" + idCriptografadoEstante);
                                   let modalInformacao = document.getElementById("informacaoEstante" + idCriptografadoEstante);
                            
                                   //Prepara o navegador para ouvir esse evento
                                   $(modalExclusaoEstante).one("hidden.bs.modal",function(){
                                         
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

                                   $(modalExclusaoEstante).find("[data-bs-dismiss='modal']").first().click();
 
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

                                   $(modalExclusaoEstante).find("[data-bs-dismiss='modal']").first().click();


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
                                 botaoClickExclusaoEstante.prop('disabled',false);
                               }
                          }

                    });

                });
                // fim da parte  de exclusão



});

