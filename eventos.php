<?php include 'includes/header.php'; ?>

<div class="container my-5">

    <div class="titulo-pagina">
    <h1>Festivais da Taverna</h1>
    <p>Celebrações dignas de uma lenda</p>
</div>
    <!-- Carrossel -->
    <div id="carrosselEventos" class="carousel slide mb-5" data-bs-ride="carousel">

        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carrosselEventos" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carrosselEventos" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carrosselEventos" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner rounded">
            <div class="carousel-item active">
                <img src="https://placehold.co/1200x500/3E2723/F5E6D3?text=A+Festa+de+Bilbo" class="d-block w-100" alt="A Festa de Bilbo">
                <div class="carousel-caption d-none d-md-block">
                    <h5>A Festa de Aniversário de Bilbo</h5>
                    <p>Uma noite inesquecível de música, comida e fogos de artifício.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/o_banque_dos_elfos.png" class="d-block w-100" alt="O Banquete dos Elfos">
                <div class="carousel-caption d-none d-md-block">
                    <h5>O Banquete dos Elfos</h5>
                    <p>Uma celebração elegante com pratos refinados e música élfica.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://placehold.co/1200x500/3E2723/F5E6D3?text=A+Noite+dos+Hobbits" class="d-block w-100" alt="A Noite dos Hobbits">
                <div class="carousel-caption d-none d-md-block">
                    <h5>A Noite dos Hobbits</h5>
                    <p>Seis refeições, muita cerveja e danças até o amanhecer.</p>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carrosselEventos" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carrosselEventos" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

    <!-- Card 1: Festa de Bilbo -->
    <div class="card mb-4 card-evento" style="border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.15);" data-bs-toggle="modal" data-bs-target="#modalBilbo">
        <div class="row g-0">
            <div class="col-md-7">
                <img src="https://placehold.co/800x450/3E2723/F5E6D3?text=Festa+de+Bilbo" class="img-fluid h-100" style="object-fit: cover; border-radius: 0.375rem 0 0 0.375rem;" alt="Festa de Bilbo">
            </div>
            <div class="col-md-5 d-flex align-items-center" style="background-color: #3E2723; border-radius: 0 0.375rem 0.375rem 0;">
                <div class="p-4 w-100">
                    <span class="badge mb-2" style="background-color: #C9A961;">Evento Especial</span>
                    <h2 class="mt-1" style="color: #F5E6D3;">A Festa de Aniversário de Bilbo</h2>
                    <p style="color: #F5E6D3; opacity: 0.85;">Uma noite inesquecível que entrou para a história do Shire. Fogos de artifício, músicos andarilhos e a melhor comida que os hobbits já provaram.</p>
                    <small style="color: #C9A961;">Setembro • O Shire</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards 2 e 3: Elfos e Hobbits -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100 card-evento" style="border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.15);" data-bs-toggle="modal" data-bs-target="#modalElfos">
                <img src="img/o_banque_dos_elfos.png" class="card-img-top" style="height: 220px; object-fit: cover;" alt="Banquete dos Elfos">
                <div class="card-body" style="background-color: #F5E6D3;">
                    <span class="badge mb-2" style="background-color: #3E2723;">Jantar Temático</span>
                    <h4 class="card-title" style="color: #3E2723;">O Banquete dos Elfos</h4>
                    <p class="card-text" style="color: #5a3e35;">Uma celebração elegante com pratos refinados e música élfica ao vivo.</p>
                    <small style="color: #C9A961; font-weight: bold;">Dezembro • Rivendell</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 card-evento" style="border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.15);" data-bs-toggle="modal" data-bs-target="#modalHobbits">
                <img src="https://placehold.co/600x350/B22222/F5E6D3?text=Noite+dos+Hobbits" class="card-img-top" style="height: 220px; object-fit: cover;" alt="Noite dos Hobbits">
                <div class="card-body" style="background-color: #F5E6D3;">
                    <span class="badge mb-2" style="background-color: #B22222;">Festival</span>
                    <h4 class="card-title" style="color: #3E2723;">A Noite dos Hobbits</h4>
                    <p class="card-text" style="color: #5a3e35;">Seis refeições, barris de cerveja artesanal e danças tradicionais do Shire.</p>
                    <small style="color: #C9A961; font-weight: bold;">Março • Bolsão</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4: Conselho de Gondor -->
    <div class="card mb-4 card-evento" style="border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.15);" data-bs-toggle="modal" data-bs-target="#modalGondor">
        <div class="row g-0">
            <div class="col-md-5 d-flex align-items-center" style="background-color: #C9A961; border-radius: 0.375rem 0 0 0.375rem;">
                <div class="p-4 w-100">
                    <span class="badge mb-2" style="background-color: #3E2723;">Jantar de Gala</span>
                    <h2 class="mt-1" style="color: #3E2723;">O Conselho de Gondor</h2>
                    <p style="color: #3E2723; opacity: 0.85;">Um jantar de gala inspirado nas tradições do grande reino de Gondor. Mesa longa, tochas nas paredes e um menu de sete etapas.</p>
                    <small style="color: #3E2723; font-weight: bold;">Julho • Minas Tirith</small>
                </div>
            </div>
            <div class="col-md-7">
                <img src="https://placehold.co/800x450/C9A961/3E2723?text=Conselho+de+Gondor" class="img-fluid h-100" style="object-fit: cover; border-radius: 0 0.375rem 0.375rem 0;" alt="Conselho de Gondor">
            </div>
        </div>
    </div>

    <!-- Card 5: Festival da Colheita -->
    <div class="card mb-4 card-evento" style="border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.15); overflow: hidden;" data-bs-toggle="modal" data-bs-target="#modalColheita">
        <img src="https://placehold.co/1200x400/B22222/F5E6D3?text=Festival+da+Colheita" class="w-100" style="height: 350px; object-fit: cover;" alt="Festival da Colheita">
        <div class="p-4" style="background-color: #F5E6D3;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge mb-2" style="background-color: #B22222;">Festival Anual</span>
                    <h3 style="color: #3E2723;">Festival da Colheita do Shire</h3>
                    <p style="color: #5a3e35;">Uma festa de outono celebrando a abundância da terra com pratos sazonais e cidra artesanal.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <small style="color: #C9A961; font-weight: bold; font-size: 1rem;">Outubro • O Shire</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 6: Reunião dos Anões -->
    <div class="card mb-5 card-evento" style="border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.15);" data-bs-toggle="modal" data-bs-target="#modalAnoes">
        <div class="row g-0">
            <div class="col-md-6">
                <img src="https://placehold.co/700x450/3E2723/C9A961?text=Reuniao+dos+Anoes" class="img-fluid h-100" style="object-fit: cover; border-radius: 0.375rem 0 0 0.375rem;" alt="Reunião dos Anões">
            </div>
            <div class="col-md-6 d-flex align-items-center" style="background-color: #F5E6D3; border-radius: 0 0.375rem 0.375rem 0;">
                <div class="p-4 w-100">
                    <span class="badge mb-2" style="background-color: #C9A961; color: #3E2723;">Noite Especial</span>
                    <h2 class="mt-1" style="color: #3E2723;">A Grande Reunião dos Anões</h2>
                    <p style="color: #5a3e35;">Uma noite barulhenta e animada com canções de mineiros, carne assada na brasa e barris de ale que nunca esvaziaram.</p>
                    <small style="color: #C9A961; font-weight: bold;">Fevereiro • Erebor</small>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal: Festa de Bilbo -->
<div class="modal fade" id="modalBilbo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #F5E6D3;">
            <div class="modal-header" style="background-color: #3E2723; border: none;">
                <h5 class="modal-title" style="color: #C9A961;">A Festa de Aniversário de Bilbo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="https://placehold.co/900x400/3E2723/F5E6D3?text=Festa+de+Bilbo" class="w-100" alt="Festa de Bilbo">
                <div class="p-4">
                    <span class="badge mb-3" style="background-color: #C9A961; color: #3E2723;">Evento Especial • Setembro • O Shire</span>
                    <p style="color: #3E2723;">Uma noite inesquecível que entrou para a história do Shire. Fogos de artifício iluminaram o céu, músicos andarilhos tocaram até as madrugadas e a melhor comida que os hobbits já provaram foi servida sem parar.</p>
                    <p style="color: #3E2723;">Bilbo desapareceu antes da meia-noite com um simples deslize do anel — mas a festa continuou até o amanhecer. Gandalf trouxe os fogos, os Tooks trouxeram o caos, e a taverna nunca mais foi a mesma.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Banquete dos Elfos -->
<div class="modal fade" id="modalElfos" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #F5E6D3;">
            <div class="modal-header" style="background-color: #3E2723; border: none;">
                <h5 class="modal-title" style="color: #C9A961;">O Banquete dos Elfos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="https://placehold.co/900x400/C9A961/3E2723?text=Banquete+dos+Elfos" class="w-100" alt="Banquete dos Elfos">
                <div class="p-4">
                    <span class="badge mb-3" style="background-color: #3E2723; color: #F5E6D3;">Jantar Temático • Dezembro • Rivendell</span>
                    <p style="color: #3E2723;">Uma celebração elegante com pratos refinados, música élfica ao vivo e vinhos raros trazidos diretamente de Rivendell. Cada prato chegou à mesa com uma história gravada em pergaminho.</p>
                    <p style="color: #3E2723;">Um menu de cinco etapas que honra a culinária dos Altos Elfos. Harpas tocando melodias milenares preencheram o salão enquanto os convidados saboreavam receitas que poucos mortais têm o privilégio de provar.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Noite dos Hobbits -->
<div class="modal fade" id="modalHobbits" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #F5E6D3;">
            <div class="modal-header" style="background-color: #B22222; border: none;">
                <h5 class="modal-title" style="color: #F5E6D3;">A Noite dos Hobbits</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="https://placehold.co/900x400/B22222/F5E6D3?text=Noite+dos+Hobbits" class="w-100" alt="Noite dos Hobbits">
                <div class="p-4">
                    <span class="badge mb-3" style="background-color: #B22222; color: #F5E6D3;">Festival • Março • Bolsão</span>
                    <p style="color: #3E2723;">Seis refeições, barris de cerveja artesanal e danças tradicionais do Shire que duraram a noite inteira. Nenhum hobbit foi embora antes do café da manhã.</p>
                    <p style="color: #3E2723;">A última dança aconteceu às 4h da manhã, seguida de uma sétima refeição improvisada com o que sobrou na cozinha. O evento mais longo já realizado na taverna — e o mais pedido para se repetir.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Conselho de Gondor -->
<div class="modal fade" id="modalGondor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #F5E6D3;">
            <div class="modal-header" style="background-color: #3E2723; border: none;">
                <h5 class="modal-title" style="color: #C9A961;">O Conselho de Gondor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="https://placehold.co/900x400/C9A961/3E2723?text=Conselho+de+Gondor" class="w-100" alt="Conselho de Gondor">
                <div class="p-4">
                    <span class="badge mb-3" style="background-color: #C9A961; color: #3E2723;">Jantar de Gala • Julho • Minas Tirith</span>
                    <p style="color: #3E2723;">Um jantar de gala inspirado nas tradições do grande reino de Gondor. Mesa longa, tochas nas paredes e um menu de sete etapas que homenageia os guerreiros e reis que moldaram a história da Terra Média.</p>
                    <p style="color: #3E2723;">Cada assento tinha o brasão de uma das províncias de Gondor. O prato principal — um pernil assado de sete horas — foi trazido à mesa com cerimônia e aplausos.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Festival da Colheita -->
<div class="modal fade" id="modalColheita" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #F5E6D3;">
            <div class="modal-header" style="background-color: #B22222; border: none;">
                <h5 class="modal-title" style="color: #F5E6D3;">Festival da Colheita do Shire</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="https://placehold.co/900x400/B22222/F5E6D3?text=Festival+da+Colheita" class="w-100" alt="Festival da Colheita">
                <div class="p-4">
                    <span class="badge mb-3" style="background-color: #B22222; color: #F5E6D3;">Festival Anual • Outubro • O Shire</span>
                    <p style="color: #3E2723;">Uma festa de outono celebrando a abundância da terra com pratos sazonais, cidra artesanal e músicos itinerantes que tocaram do meio-dia à meia-noite.</p>
                    <p style="color: #3E2723;">As mesas foram montadas no jardim da taverna, entre lanternas de abóbora e guirlandas de folhas secas. O evento mais aguardado do ano — e o que mais vendeu torta de maçã na história da casa.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Reunião dos Anões -->
<div class="modal fade" id="modalAnoes" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #F5E6D3;">
            <div class="modal-header" style="background-color: #3E2723; border: none;">
                <h5 class="modal-title" style="color: #C9A961;">A Grande Reunião dos Anões</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="https://placehold.co/900x400/3E2723/C9A961?text=Reuniao+dos+Anoes" class="w-100" alt="Reunião dos Anões">
                <div class="p-4">
                    <span class="badge mb-3" style="background-color: #C9A961; color: #3E2723;">Noite Especial • Fevereiro • Erebor</span>
                    <p style="color: #3E2723;">Uma noite barulhenta e animada com canções de mineiros, carne assada diretamente na brasa e barris de ale que nunca esvaziaram. Os anões chegaram antes do anoitecer e só saíram com o sol alto.</p>
                    <p style="color: #3E2723;">Trouxeram seus próprios instrumentos — bombos, gaitas e um alaúde de corda de aço — e improvisaram uma orquestra que fez as paredes da taverna vibrarem. Os vizinhos reclamaram. Ninguém se importou.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>