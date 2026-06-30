<?php include 'includes/header.php'; ?>

    <div class="container my-5">

        <div class="titulo-pagina">
            <div class="titulo-pagina-detalhe"></div>
            <h1>Envie um Corvo</h1>
            <p>As mensagens chegam a tempo — ou não chegam</p>
            <div class="titulo-pagina-detalhe"></div>
        </div>

        <div class="row">

            <div class="col-md-7">
                <p>Tem uma dúvida, sugestão ou quer fazer uma reserva? Mande seu corvo!</p>
                <button type="button" class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#modalContato">
                    Enviar Corvo
                </button>
            </div>

            <div class="col-md-5">
                <h3>Informações de contato vão aqui</h3>
            </div>

        </div>

        <!-- Modal do formulário de contato -->
        <div class="modal fade" id="modalContato" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Envie um Corvo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <form action="php/processar_contato.php" method="POST" id="formContato">

                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome</label>
                                <input type="text" class="form-control" id="nome" name="nome">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>

                            <div class="mb-3">
                                <label for="assunto" class="form-label">Assunto</label>
                                <input type="text" class="form-control" id="assunto" name="assunto">
                            </div>

                            <div class="mb-3">
                                <label for="mensagem" class="form-label">Mensagem</label>
                                <textarea class="form-control" id="mensagem" name="mensagem" rows="5"></textarea>
                            </div>

                            <button type="submit" class="btn btn-danger">Enviar Corvo</button>

                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>

<?php include 'includes/footer.php'; ?>