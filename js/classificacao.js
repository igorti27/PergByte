
$(document).ready(function(){

             //Parte de consulta
            $('#lupaClassificacao').click(function(evento) {

                  evento.preventDefault();

                $.ajax({
                    url: '../php/forms/busca/campobuscaclassificacoes.php', // qual script no servidor irá processar a requisição
                    type: 'POST',
                    dataType: 'json', // Informa ao Servidor qual tipo de dado eu quero que ele retorne para mim
                    data: {
                        pesquisaClassificacoes: $('#pesquisaClassificacoes').val() 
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
            $('#btnCadastroClassificacao').click(function(evento){

                evento.preventDefault();

                let botaoClickCadastroAutor = $(this); // Captura o modal que está associado ao botão
                let modalCadastroAutor = botaoClickCadastroAutor.closest(".modal"); //Sobe até o modal de cadastro

                $.ajax({

                     url: "../php/forms/cadastros/cadastroautor.php",
                     type: 'POST',
                     dataType: 'json',
                     data: {

                        nomeCadastroAutor: $('#nomeCadastroAutor').val(),
                        descricaoCadastroAutor: $('#descricaoCadastroAutor').val(),
                        nacionalidadeCadastroAutor: $('#nacionalidadeCadastroAutor').val()
                         
                     },
                     beforeSend: function(){


                     },
                     success: function(resposta){

                         $("#notificacaoErrorNomeAutor").text("");
                         $("#notificacaoErrorDescricaoAutor").text("");
                         $("#notificacaoErrorNacionalidadeAutor").text("");
                         
                          if(resposta.error == true){

                             if(resposta.campo == "notificacaoErrorNomeAutor"){

                                  $("#notificacaoErrorNomeAutor").text(resposta.msg);

                             }

                             if(resposta.campo == "notificacaoErrorDescricaoAutor"){

                                  $("#notificacaoErrorDescricaoAutor").text(resposta.msg);
 
                             }
 
                            if(resposta.campo == "notificacaoErrorNacionalidadeAutor"){
                               
                                 $("#notificacaoErrorNacionalidadeAutor").text(resposta.msg);

                            }

                            if(resposta.campo == "notificacaoErrorAutor"){
                               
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

                            $("#nomeCadastroAutor").val("");
                            $("#nacionalidadeCadastroAutor").val("");
                            $("#descricaoCadastroAutor").val("");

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

                             modalCadastroAutor.find("[data-bs-dismiss='modal']").click();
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
                $(document).on('click','.btnSalvarAlteracoesClassificacao', function(evento){

                     evento.preventDefault();

                     let botaoClickEdicaoAutor = $(this); // Captura o modal que está associado ao botão

                     let modalEdicaoAutor = botaoClickEdicaoAutor.closest(".modal"); //Sobe até o inicio do card

                     
                     let id = modalEdicaoAutor.find("input[name='idEdicaoAutor']").val();
                     let nome = modalEdicaoAutor.find("input[name='nomeEdicaoAutor']").val();
                     let nacionalidade = modalEdicaoAutor.find("input[name='nacionalidadeEdicaoAutor']").val();
                     let descricao = modalEdicaoAutor.find("textarea[name='descricaoEdicaoAutor']").val();

                     $.ajax({

                         url: "../php/forms/edicoes/edicaoautor.php",
                         type: "POST",
                         dataType: "json",
                         data: {

                              // find() desse a arvore do modal ate achar os inputs com esses names e val() pega esses valores

                               idEdicaoAutor: id,
                               nomeEdicaoAutor: nome,
                               nacionalidadeEdicaoAutor: nacionalidade,
                               descricaoEdicaoAutor: descricao,

                         },

                         beforeSend: function(){
                            botaoClickEdicaoAutor.prop('disabled',true); //Impedindo doubleClick;
                         },

                         success: function(resposta){

                            //Limpeza dos <span></span>

                             $(modalEdicaoAutor).on("hidden.bs.modal show.bs.modal",function(){
                                         
                                         $(document.getElementById("notificacaoErrorEdicaoNomeAutor" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoDescricaoAutor" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoNacionalidadeAutor" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoIdAutor" + id)).text(" ");
                                         

                                         //one() -> Anexe um manipulador a um evento para os elementos.
                                         //  O manipulador é executado no máximo uma vez por elemento por tipo de evento.
                                        
                                         // .one( eventos [, dados ], manipulador )
                                         //           |                     |
                                         // Assim que ocorrer esse evento, ocorra isto
                            });


                        if(resposta.error == true){
                         
                             if(resposta.campo == "notificacaoErrorEdicaoNomeAutor"){

                                  $(document.getElementById("notificacaoErrorEdicaoNomeAutor" + id)).text(resposta.msg);

                             } else if(resposta.campo == "notificacaoErrorEdicaoDescricaoAutor"){

                                  $(document.getElementById("notificacaoErrorEdicaoDescricaoAutor" + id)).text(resposta.msg);
 
                             }else if(resposta.campo == "notificacaoErrorEdicaoNacionalidadeAutor"){
                               
                                 $(document.getElementById("notificacaoErrorEdicaoNacionalidadeAutor" + id)).text(resposta.msg);

                            }else if(resposta.campo == "notificacaoErrorEdicaoIdAutor"){
                                $(document.getElementById("notificacaoErrorEdicaoIdAutor" + id)).text(resposta.msg);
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
                            let nacAutor  = nacionalidade.trim() === "" ? "-" : nacionalidade.trim();
                            let descAutor = descricao.trim() === "" ? "-" : descricao.trim();


                               //campos Card mostrado
                              $("#nomeAutorCard" + id).text(nomeLimpo);
                              $("#nacionalidadeAutorCard" + id).html("<strong>Nacionalidade: </strong>" + nacAutor);

                             // campos Modal de informaçẽs
                              $("#nomeAutorInfo" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                              $("#nacionalidadeAutorInfo" + id).html("<strong>Nacionalidade:</strong> " + nacAutor);
                              $("#descricaoAutorInfo" + id).html("<strong>Descrição:</strong> " + descAutor);

                            // campos modal de excluir
                             $("#nomeAutorExclusao" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                             $("#nacionalidadeAutorExclusao" + id).html("<strong>Nacionalidade:</strong> " + nacAutor);
                             $("#descricaoAutorExclusao" + id).html("<strong>Descrição:</strong> " + descAutor);

                            //campos do modal de edição
                              modalEdicaoAutor.find("input[name='nomeEdicaoAutor']").val(nomeLimpo);
                              modalEdicaoAutor.find("input[name='nacionalidadeEdicaoAutor']").val(nacAutor);
                              modalEdicaoAutor.find("textarea[name='descricaoEdicaoAutor']").val(descAutor);

                            //Ativa o botão "Cancelar", fechando o modal
                            modalEdicaoAutor.find("[data-bs-dismiss='modal']").first().click();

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
                           botaoClickEdicaoAutor.prop('disabled',false);
                         }
                     });

                 });
                 // FIm da parte de edição

                 // Parte de exclusão
                $(document).on('click','.btnExcluirClassificacao',function(evento){

                    evento.preventDefault();

                    let botaoClickExclusaoAutor = $(this); //captura o modal associado ao botão

                    let modalExclusaoAutor = botaoClickExclusaoAutor.closest(".modal"); //Subimos para o modal de exclusão

                    let idCriptografadoAutor = modalExclusaoAutor.find("input[name='idExclusaoAutor']").val(); //Desce a arvóre do modal até a achar o input com esse name

                    let exclusaoOcorreu = false;

                    $.ajax({

                          url: "../php/forms/exclusoes/exclusaoautor.php",
                          type: "POST",
                          dataType: 'json',
                          data:{

                               idExclusaoAutor: idCriptografadoAutor
                          },
                          beforeSend: function(){
                              
                             botaoClickExclusaoAutor.prop('disabled',true);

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

                                $(modalExclusaoAutor).find("[data-bs-dismiss='modal']").first().click();


                            }else{

                                 

                                if(resposta.campo === "notificacaoSucessoAutor"){

                                   let modalResposta = document.getElementById("resultadoPesquisaAutor" + idCriptografadoAutor);
                                   let modalEdicao = document.getElementById("edicaoAutor" + idCriptografadoAutor);
                                   let modalExclusao = document.getElementById("exclusaoAutor" + idCriptografadoAutor);
                                   let modalInformacao = document.getElementById("informacaoAutor" + idCriptografadoAutor);
                            
                                   //Prepara o navegador para ouvir esse evento
                                   $(modalExclusaoAutor).one("hidden.bs.modal",function(){
                                         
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

                                   $(modalExclusaoAutor).find("[data-bs-dismiss='modal']").first().click();
 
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

                                   $(modalExclusaoAutor).find("[data-bs-dismiss='modal']").first().click();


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
                                 botaoClickExclusaoAutor.prop('disabled',false);
                               }
                          }

                    });

                });
                // fim da parte  de exclusão



});

