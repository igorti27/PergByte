 <!--Janela de edição-->
      <div class='modal' tabindex='-1' id='modificarEstante'>
        <div class='modal-dialog'>
          <div class='modal-content'>
            <div class='modal-header'>
              <h5 class='modal-title'>Cadastrando..</h5>
              <button
                type='button'
                class='btn-close'
                data-bs-dismiss='modal'
                aria-label='Close'
              ></button>
            </div>
            <div class='modal-body'>
              <form
                action='#'
                target='_self'
                method='post'
                id='formularioEdicaoEstante'
              >
                <div class='row g-3'>
                  <div class='col-6'>
                    <label for='identificacaoEdicaoEstante' class='form-label'
                      >Identificação:</label
                    >
                    <input
                      type='text'
                      class='form-control'
                      id='identificacaoEdicaoEstante'
                      name='identificacaoEdicaoEstante'
                      required
                    />
                  </div>
                  <div class='col-12'>
                    <label for='localizacaoEdicaoEstante' class='form-label'
                      >Localização:</label
                    >
                    <input
                      type='text'
                      class='form-control'
                      id='localizacaoEdicaoEstante'
                      name='localizacaoEdicaoEstante'
                      required
                    />
                  </div>
                  <div class='col-12'>
                    <label for='secaoEdicaoEstante' class='form-label'
                      >Seção:</label
                    >
                    <select id='secaoEdicaoEstante' name='secaoEdicaoEstante'>
                      <option value='ficacaoCientifica'>
                        Ficção Científica
                      </option>
                      <option value='filosofia'>Filosofia</option>
                      <option value='historica'>Histórica</option>
                      <option value='romance'>Romance</option>

                      <option value='fantasia'>Fantasia</option>

                      <option value='ficcaoCientifica'>
                        Ficção Científica
                      </option>

                      <option value='terror'>Terror</option>

                      <option value='suspense'>Suspense</option>

                      <option value='poesia'>Poesia</option>
                    </select>
                  </div>
                  <div class='col-12 d-flex flex-column'>
                    <label for='secaoDescricaoEstanteEdicao' class='form-label'
                      >Descrição:</label
                    >
                    <textarea
                      id='secaoDescricaoEstanteEdicao'
                      name='secaoDescricaoEstanteEdicao'
                      rows='7'
                      cols='7'
                    ></textarea>
                  </div>
                </div>
              </form>
            </div>
            <div class='modal-footer'>
              <button
                type='button'
                class='btn btn-danger'
                data-bs-dismiss='modal'
              >
                Cancelar
              </button>
              <button type='button' class='btn btn-primary'>
                Salvar Alterações
              </button>
            </div>
          </div>
        </div>
      </div>

      <!--Resultados da Pesquisa-->
      <div class='row justify-content-center ms-5'>
        <div class='col-md-8 mt-3'>
          <div class='card shadow-sm'>
            <div
              class='card-body'
              id='resultadoPesquisa'
              data-bs-toggle='modal'
              data-bs-target='#informacoesEstante'
            >
              <div class='border rounded p-3 mb-3'>
                <div
                  class='d-flex flex-column flex-md-row align-items-center justify-content-between gap-3'
                >
                  <!-- Informações -->
                  <div class='flex-grow-1 d'>
                    <h5 class='mb-1'>1-C</h5>

                    <p class='mb-0 text-muted'>Localizacao: XXXXXXXXXXXXXXX</p>

                    <p class='mb-0 text-muted'>
                      Livros Associados: Alice no País das Maravilhas, Dácrula,
                      Dom Casmurro
                    </p>
                  </div>

                  <!--Botões-->
                  <div class='d-flex flex-nowrap gap-2'>
                    <div
                      class='btn btn-success'
                      data-bs-toggle='modal'
                      data-bs-target='#modificarEstante'
                      data-stop-propagation
                    >
                      <i>
                        <svg
                          xmlns='http://www.w3.org/2000/svg'
                          width='2em'
                          height='2em'
                          viewBox='0 0 24 24'
                        >
                          <path d='M0 0h24v24H0z' fill='none' />
                          <path
                            fill='currentColor'
                            d='m19.71 8.04l-2.34 2.33l-3.75-3.75l2.34-2.33c.39-.39 1.04-.39 1.41 0l2.34 2.34c.39.37.39 1.02 0 1.41M3 17.25L13.06 7.18l3.75 3.75L6.75 21H3zM16.62 5.04l-1.54 1.54l2.34 2.34l1.54-1.54zM15.36 11L13 8.64l-9 9.02V20h2.34z'
                          />
                        </svg>
                      </i>
                    </div>

                    <div
                      class='btn btn-primary'
                      data-bs-toggle='modal'
                      data-bs-target='#avisoexclusao'
                      data-stop-propagation
                    >
                      <i>
                        <svg
                          xmlns='http://www.w3.org/2000/svg'
                          width='2em'
                          height='2em'
                          viewBox='0 0 24 24'
                        >
                          <path d='M0 0h24v24H0z' fill='none' />
                          <path
                            fill='none'
                            stroke='currentColor'
                            stroke-linecap='round'
                            stroke-linejoin='round'
                            stroke-width='2'
                            d='M4 7h16m-10 4v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3'
                          />
                        </svg>
                      </i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
     