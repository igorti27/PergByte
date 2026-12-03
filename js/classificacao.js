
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
            $('#btnCadastroClassificacao').click(function(evento){

                evento.preventDefault();

                let botaoClickCadastroClassificacao = $(this); // Captura o modal que está associado ao botão
                let modalCadastroClassificacao = botaoClickCadastroClassificacao.closest(".modal"); //Sobe até o modal de cadastro

                $.ajax({

                     url: "../php/forms/cadastros/cadastroclassificacao.php",
                     type: 'POST',
                     dataType: 'json',
                     data: {

                        nomeCadastroClassificacao: $('#nomeCadastroClassificacao').val(),
                        descricaoCadastroClassificacao: $('#descricaoCadastroClassificacao').val(),
                        codigoCDDCadastroClassificacao: $('#codigoCDDCadastroClassificacao').val()
                         
                     },
                     beforeSend: function(){

                      $("#btnCadastroClassificacao").prop("disabled",true);

                     },
                     success: function(resposta){

                         $("#notificacaoErrorNomeClassificacao").text("");
                         $("#notificacaoErrorDescricaoClassificacao").text("");
                         $("#notificacaoErrorcodigoCDDClassificacao").text("");
                         
                          if(resposta.error == true){

                             if(resposta.campo == "notificacaoErrorNomeClassificacao"){

                                  $("#notificacaoErrorNomeClassificacao").text(resposta.msg);

                             }

                             if(resposta.campo == "notificacaoErrorDescricaoClassificacao"){

                                  $("#notificacaoErrorDescricaoClassificacao").text(resposta.msg);
 
                             }
 
                            if(resposta.campo == "notificacaoErrorcodigoCDDClassificacao"){
                               
                                 $("#notificacaoErrorcodigoCDDClassificacao").text(resposta.msg);

                            }

                            if(resposta.campo == "notificacaoErrorClassificacao"){
                               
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

                            $("#nomeCadastroClassificacao").val("");
                            $("#codigoCDDCadastroClassificacao").val("");
                            $("#descricaoCadastroClassificacao").val("");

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

                             modalCadastroClassificacao.find("[data-bs-dismiss='modal']").click();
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
                         
                      $("#btnCadastroClassificacao").prop("disabled",false);

                    }

                 });

            });
            //Fim da parte de cadastro


               //$(document) -> leitura documento, por ser dinâmico, é possível que apenas $(".btnSal...")  gere bug
               // O mesmo vale para excluir
               //Parte de Edicao
                $(document).on('click','.btnSalvarAlteracoesClassificacao', function(evento){

                     evento.preventDefault();

                     let botaoClickEdicaoClassificacao = $(this); // Captura o modal que está associado ao botão

                     let modalEdicaoClassificacao = botaoClickEdicaoClassificacao.closest(".modal"); //Sobe até o inicio do card

                     
                     let id = modalEdicaoClassificacao.find("input[name='idEdicaoClassificacao']").val();
                     let nome = modalEdicaoClassificacao.find("input[name='nomeEdicaoClassificacao']").val();
                     let codigoCDD = modalEdicaoClassificacao.find("input[name='codigoCDDEdicaoClassificacao']").val();
                     let descricao = modalEdicaoClassificacao.find("textarea[name='descricaoEdicaoClassificacao']").val();

                     $.ajax({

                         url: "../php/forms/edicoes/edicaoclassificacao.php",
                         type: "POST",
                         dataType: "json",
                         data: {

                              // find() desse a arvore do modal ate achar os inputs com esses names e val() pega esses valores

                               idEdicaoClassificacao: id,
                               nomeEdicaoClassificacao: nome,
                               codigoCDDEdicaoClassificacao: codigoCDD,
                               descricaoEdicaoClassificacao: descricao,

                         },

                         beforeSend: function(){
                            botaoClickEdicaoClassificacao.prop('disabled',true); //Impedindo doubleClick;
                         },

                         success: function(resposta){

                            //Limpeza dos <span></span>

                             $(modalEdicaoClassificacao).on("hidden.bs.modal show.bs.modal",function(){
                                         
                                         $(document.getElementById("notificacaoErrorEdicaonome" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoDescricaoClassificacao" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaocodigoCDDClassificacao" + id)).text(" ");
                                         $(document.getElementById("notificacaoErrorEdicaoIdClassificacao" + id)).text(" ");
                                         

                                         //one() -> Anexe um manipulador a um evento para os elementos.
                                         //  O manipulador é executado no máximo uma vez por elemento por tipo de evento.
                                        
                                         // .one( eventos [, dados ], manipulador )
                                         //           |                     |
                                         // Assim que ocorrer esse evento, ocorra isto
                            });

                         $(document.getElementById("notificacaoErrorEdicaonome" + id)).text(" ");
                         $(document.getElementById("notificacaoErrorEdicaoDescricaoClassificacao" + id)).text(" ");
                         $(document.getElementById("notificacaoErrorEdicaocodigoCDDClassificacao" + id)).text(" ");
                         $(document.getElementById("notificacaoErrorEdicaoIdClassificacao" + id)).text(" ");


                        if(resposta.error == true){
                         
                             if(resposta.campo == "notificacaoErrorEdicaonome"){

                                  $(document.getElementById("notificacaoErrorEdicaonome" + id)).text(resposta.msg);

                             } else if(resposta.campo == "notificacaoErrorEdicaoDescricaoClassificacao"){

                                  $(document.getElementById("notificacaoErrorEdicaoDescricaoClassificacao" + id)).text(resposta.msg);
 
                             }else if(resposta.campo == "notificacaoErrorEdicaocodigoCDDClassificacao"){
                               
                                 $(document.getElementById("notificacaoErrorEdicaocodigoCDDClassificacao" + id)).text(resposta.msg);

                            }else if(resposta.campo == "notificacaoErrorEdicaoIdClassificacao"){
                                $(document.getElementById("notificacaoErrorEdicaoIdClassificacao" + id)).text(resposta.msg);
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
                            let nacClassificacao  = codigoCDD.trim() === "" ? "-" : codigoCDD.trim();
                            let descClassificacao = descricao.trim() === "" ? "-" : descricao.trim();


                               //campos Card mostrado
                              $("#nomeClassificacaoCard" + id).text(nomeLimpo);
                              $("#codigoCDDClassificacaoCard" + id).html("<strong>codigoCDD: </strong>" + nacClassificacao);

                             // campos Modal de informaçẽs
                              $("#nomeClassificacaoInfo" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                              $("#codigoCDDClassificacaoInfo" + id).html("<strong>codigoCDD:</strong> " + nacClassificacao);
                              $("#descricaoClassificacaoInfo" + id).html("<strong>Descrição:</strong> " + descClassificacao);

                            // campos modal de excluir
                             $("#nomeClassificacaoExclusao" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                             $("#codigoCDDClassificacaoExclusao" + id).html("<strong>codigoCDD:</strong> " + nacClassificacao);
                             $("#descricaoClassificacaoExclusao" + id).html("<strong>Descrição:</strong> " + descClassificacao);

                            //campos do modal de edição
                              modalEdicaoClassificacao.find("input[name='nomeEdicaoClassificacao']").val(nomeLimpo);
                              modalEdicaoClassificacao.find("input[name='codigoCDDEdicaoClassificacao']").val(nacClassificacao);
                              modalEdicaoClassificacao.find("textarea[name='descricaoEdicaoClassificacao']").val(descClassificacao);

                            //Ativa o botão "Cancelar", fechando o modal
                            modalEdicaoClassificacao.find("[data-bs-dismiss='modal']").first().click();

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
                           botaoClickEdicaoClassificacao.prop('disabled',false);
                         }
                     });

                 });
                 // FIm da parte de edição

                 // Parte de exclusão
                $(document).on('click','.btnExcluirClassificacao',function(evento){

                    evento.preventDefault();

                    let botaoClickExclusaoClassificacao = $(this); //captura o modal associado ao botão

                    let modalExclusaoClassificacao = botaoClickExclusaoClassificacao.closest(".modal"); //Subimos para o modal de exclusão

                    let idCriptografadoClassificacao = modalExclusaoClassificacao.find("input[name='idExclusaoClassificacao']").val(); //Desce a arvóre do modal até a achar o input com esse name

                    let exclusaoOcorreu = false;

                    $.ajax({

                          url: "../php/forms/exclusoes/exclusaoClassificacao.php",
                          type: "POST",
                          dataType: 'json',
                          data:{

                               idExclusaoClassificacao: idCriptografadoClassificacao
                          },
                          beforeSend: function(){
                              
                             botaoClickExclusaoClassificacao.prop('disabled',true);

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

                                $(modalExclusaoClassificacao).find("[data-bs-dismiss='modal']").first().click();


                            }else{

                                 

                                if(resposta.campo === "notificacaoSucessoClassificacao"){

                                   let modalResposta = document.getElementById("resultadoPesquisaClassificacao" + idCriptografadoClassificacao);
                                   let modalEdicao = document.getElementById("edicaoClassificacao" + idCriptografadoClassificacao);
                                   let modalExclusao = document.getElementById("exclusaoClassificacao" + idCriptografadoClassificacao);
                                   let modalInformacao = document.getElementById("informacaoClassificacao" + idCriptografadoClassificacao);
                            
                                   //Prepara o navegador para ouvir esse evento
                                   $(modalExclusaoClassificacao).one("hidden.bs.modal",function(){
                                         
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

                                   $(modalExclusaoClassificacao).find("[data-bs-dismiss='modal']").first().click();
 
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

                                   $(modalExclusaoClassificacao).find("[data-bs-dismiss='modal']").first().click();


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
                                 botaoClickExclusaoClassificacao.prop('disabled',false);
                               }
                          }

                    });

                });
                // fim da parte  de exclusão



});

