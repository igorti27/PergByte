
$(document).ready(function(){

             //Parte de consulta
            $('#lupaLeitor').click(function(evento) {

                  evento.preventDefault();

                $.ajax({
                    url: '../php/forms/busca/campobuscaleitores.php', // qual script no servidor irá processar a requisição
                    type: 'POST',
                    dataType: 'json', // Informa ao Servidor qual tipo de dado eu quero que ele retorne para mim
                    data: {
                        pesquisaLeitores: $('#pesquisaLeitores').val() 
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
            $('#btnCadastroLeitor').click(function(evento){

                evento.preventDefault();

                let botaoClickCadastroLeitor = $(this); // Captura o modal que está associado ao botão
                let modalCadastroLeitor = botaoClickCadastroLeitor.closest(".modal"); //Sobe até o modal de cadastro

                $.ajax({

                     url: "../php/forms/cadastros/cadastroleitor.php",
                     type: 'POST',
                     dataType: 'json',
                     data: {

                        nomeCadastroLeitor: $('#nomeCadastroLeitor').val(),
                        cpfCadastroLeitor: $('#cpfCadastroLeitor').val(),
                        emailCadastroLeitor: $('#emailCadastroLeitor').val(),
                        senhaCadastroLeitor: $('#senhaCadastroLeitor').val(),
                        confirmacaoSenhaCadastroLeitor: $('#confirmacaoSenhaCadastroLeitor').val(),
                        dataNascimentoCadastroLeitor:$('#dataNascimentoCadastroLeitor').val(),


                        //Imagem

                         
                     },
                     beforeSend: function(){


                     },
                     success: function(resposta){

                         $("#notificacaoErrorNomeLeitor").text("");
                         $("#notificacaoErrorCPFLeitor").text("");
                         $("#notificacaoErrorEmailLeitor").text("");
                         $("#notificacaoErrorSenhaLeitor").text("");
                         $("#notificacaoErrorConfirmacaoSenhaLeitor").text("");
                         $("#notificacaoErrorImagemLeitor").text("");
                         $("#notificacaoErrorDataNascimentoLeitor").text("");

                         
                          if(resposta.error == true){

                             if(resposta.campo == "notificacaoErrorNomeLeitor"){

                                  $("#notificacaoErrorNomeLeitor").text(resposta.msg);

                             }

                             if(resposta.campo == "notificacaoErrorCPFLeitor"){

                                  $("#notificacaoErrorCPFLeitor").text(resposta.msg);
 
                             }
 
                            if(resposta.campo == "notificacaoErrorEmailLeitor"){
                               
                                 $("#notificacaoErrorEmailLeitor").text(resposta.msg);

                            }

                           
                            if(resposta.campo == "notificacaoErrorSenhaLeitor"){
                               
                                 $("#notificacaoErrorSenhaLeitor").text(resposta.msg);

                            }


                            if(resposta.campo == "notificacaoErrorConfirmacaoSenhaLeitor"){
                               
                                 $("#notificacaoErrorConfirmacaoSenhaLeitor").text(resposta.msg);

                            }

                            if(resposta.campo == "notificacaoErrorImagemLeitor"){
                               
                                 $("#notificacaoErrorImagemLeitor").text(resposta.msg);

                            }

                             if(resposta.campo == "notificacaoErrorDataNascimentoLeitor"){
                               
                                 $("#notificacaoErrorDataNascimentoLeitor").text(resposta.msg);

                            }

                            if(resposta.campo == "notificacaoErrorLeitor"){
                               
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

                            $("#nomeCadastroLeitor").val("");
                            $("#emailCadastroLeitor").val("");
                            $("#cpfCadastroLeitor").val("");
                            $("#senhaCadastroLeitor").val("");
                            $("#confirmacaoSenhaCadastroLeitor").val("");
                            $("#dataNascimentoCadastroLeitor").val("");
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

                             modalCadastroLeitor.find("[data-bs-dismiss='modal']").click();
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
                $(document).on('click','.btnSalvarAlteracoesLeitor', function(evento){

                     evento.preventDefault();

                     let botaoClickEdicaoLeitor = $(this); // Captura o modal que está associado ao botão

                     let modalEdicaoLeitor = botaoClickEdicaoLeitor.closest(".modal"); //Sobe até o inicio do card

                     
                     let id = modalEdicaoLeitor.find("input[name='idEdicaoLeitor']").val();
                     let nome = modalEdicaoLeitor.find("input[name='nomeEdicaoLeitor']").val();
                     let email = modalEdicaoLeitor.find("input[name='emailEdicaoLeitor']").val();
                     let cpf = modalEdicaoLeitor.find("input[name='cpfEdicaoLeitor']").val();
                     let senha = modalEdicaoLeitor.find("input[name='senhaEdicaoLeitor']").val();
                     let confirmacaoSenha = modalEdicaoLeitor.find("input[name='confirmacaoSenhaEdicaoLeitor]").val();
                     let dataNascimento = modalEdicaoLeitor.find("input[name='dataNascimentoEdicaoLeitor'").val();
                     //Imagem

                     $.ajax({

                         url: "../php/forms/edicoes/edicaoLeitor.php",
                         type: "POST",
                         dataType: "json",
                         data: {

                              // find() desse a arvore do modal ate achar os inputs com esses names e val() pega esses valores

                               idEdicaoLeitor: id,
                               nomeEdicaoLeitor: nome,
                               emailEdicaoLeitor: email,
                               cpfEdicaoLeitor: cpf,
                               senhaEdicaoLeitor: senha,
                               confirmacaoSenhaEdicaoLeitor: confirmacaoSenha,
                               dataNascimentoEdicaoLeitor: dataNascimento,
                               //Imagem

                         },

                         beforeSend: function(){
                            botaoClickEdicaoLeitor.prop('disabled',true); //Impedindo doubleClick;
                         },

                         success: function(resposta){

                            //Limpeza dos <span></span>

                             $(modalEdicaoLeitor).on("hidden.bs.modal show.bs.modal",function(){
                                         
                                         $(document.getElementById("notificacaoErrorEdicaoNomeLeitor" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoCPFLeitor" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoEmailLeitor" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoIdLeitor" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoSenhaLeitor" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoConfirmacaoSenhaLeitor" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoDataNascimentoLeitor" + id)).text("");
                                         $(document.getElementById("notificacaoErrorEdicaoImagemLeitor" + id)).text("");

                                         // Imagem 
                                         

                                         //one() -> Anexe um manipulador a um evento para os elementos.
                                         //  O manipulador é executado no máximo uma vez por elemento por tipo de evento.
                                        
                                         // .one( eventos [, dados ], manipulador )
                                         //           |                     |
                                         // Assim que ocorrer esse evento, ocorra isto
                            });


                        if(resposta.error == true){
                         
                             if(resposta.campo == "notificacaoErrorEdicaoNomeLeitor"){

                                  $(document.getElementById("notificacaoErrorEdicaoNomeLeitor" + id)).text(resposta.msg);

                             } else if(resposta.campo == "notificacaoErrorEdicaoCPF"){

                                  $(document.getElementById("notificacaoErrorEdicaoCPFLeitor" + id)).text(resposta.msg);
 
                             }else if(resposta.campo == "notificacaoErrorEdicaoEmailL"){
                               
                                 $(document.getElementById("notificacaoErrorEdicaoEmailLeitor" + id)).text(resposta.msg);

                            }else if(resposta.campo == "notificacaoErrorEdicaoIdLeitor"){

                                $(document.getElementById("notificacaoErrorEdicaoIdLeitor" + id)).text(resposta.msg);

                            }else if(resposta.campo =="notificacaoErrorEdicaoDataNascimento"){

                                $(document.getElementById("notificacaoErrorEdicaoDataNascimentoLeitor" + id)).text(resposta.msg);
                           
                            }else if(resposta.campo == "notificacaoErrorEdicaoSenha"){

                                $(document.getElementById("notificacaoErrorEdicaoSenhaLeitor" + id)).text(resposta.msg);


                            }else if(resposta.campo == "notificacaoErrorEdicaoConfirmacaoSenha"){

                                $(document.getElementById("notificacaoErrorEdicaoSenhaLeitor" + id)).text(resposta.msg);
                           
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
                            let nacLeitor  = email.trim() 
                            let descLeitor = cpf.trim() =


                               //campos Card mostrado
                              $("#nomeLeitorCard" + id).text(nomeLimpo);
                              $("#emailLeitorCard" + id).html("<strong>email: </strong>" + nacLeitor);

                             // campos Modal de informaçẽs
                              $("#nomeLeitorInfo" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                              $("#emailLeitorInfo" + id).html("<strong>email:</strong> " + nacLeitor);
                              $("#cpfLeitorInfo" + id).html("<strong>Descrição:</strong> " + descLeitor);

                            // campos modal de excluir
                             $("#nomeLeitorExclusao" + id).html("<strong>Nome:</strong> " + nomeLimpo);
                             $("#emailLeitorExclusao" + id).html("<strong>email:</strong> " + nacLeitor);
                             $("#cpfLeitorExclusao" + id).html("<strong>Descrição:</strong> " + descLeitor);

                            //campos do modal de edição
                              modalEdicaoLeitor.find("input[name='nomeEdicaoLeitor']").val(nomeLimpo);
                              modalEdicaoLeitor.find("input[name='emailEdicaoLeitor']").val(nacLeitor);
                              modalEdicaoLeitor.find("textarea[name='cpfEdicaoLeitor']").val(descLeitor);

                            //Ativa o botão "Cancelar", fechando o modal
                            modalEdicaoLeitor.find("[data-bs-dismiss='modal']").first().click();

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
                           botaoClickEdicaoLeitor.prop('disabled',false);
                         }
                     });

                 });
                 // FIm da parte de edição

                 // Parte de exclusão
                $(document).on('click','.btnExcluirLeitor',function(evento){

                    evento.preventDefault();

                    let botaoClickExclusaoLeitor = $(this); //captura o modal associado ao botão

                    let modalExclusaoLeitor = botaoClickExclusaoLeitor.closest(".modal"); //Subimos para o modal de exclusão

                    let idCriptografadoLeitor = modalExclusaoLeitor.find("input[name='idExclusaoLeitor']").val(); //Desce a arvóre do modal até a achar o input com esse name

                    let exclusaoOcorreu = false;

                    $.ajax({

                          url: "../php/forms/exclusoes/exclusaoLeitor.php",
                          type: "POST",
                          dataType: 'json',
                          data:{

                               idExclusaoLeitor: idCriptografadoLeitor
                          },
                          beforeSend: function(){
                              
                             botaoClickExclusaoLeitor.prop('disabled',true);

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

                                $(modalExclusaoLeitor).find("[data-bs-dismiss='modal']").first().click();


                            }else{

                                 

                                if(resposta.campo === "notificacaoSucessoLeitor"){

                                   let modalResposta = document.getElementById("resultadoPesquisaLeitor" + idCriptografadoLeitor);
                                   let modalEdicao = document.getElementById("edicaoLeitor" + idCriptografadoLeitor);
                                   let modalExclusao = document.getElementById("exclusaoLeitor" + idCriptografadoLeitor);
                                   let modalInformacao = document.getElementById("informacaoLeitor" + idCriptografadoLeitor);
                            
                                   //Prepara o navegador para ouvir esse evento
                                   $(modalExclusaoLeitor).one("hidden.bs.modal",function(){
                                         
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

                                   $(modalExclusaoLeitor).find("[data-bs-dismiss='modal']").first().click();
 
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

                                   $(modalExclusaoLeitor).find("[data-bs-dismiss='modal']").first().click();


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
                                 botaoClickExclusaoLeitor.prop('disabled',false);
                               }
                          }

                    });

                });
                // fim da parte  de exclusão



});

