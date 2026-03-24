<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_prisma/configs/authenticator.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" sizes="16x16" href="/app_prisma/public/img/play.svg">
    <title>Prisma - Catalogo</title>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/app_prisma/public/css/style.css">
    <link rel="stylesheet" href="/app_prisma/public/css/buttons.css">
</head>

<body class="d-flex flex-column min-vh-100 bg-main text-white">
    <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_prisma/includes/navbar.php"); ?>

    <div class="hero-prisma d-flex flex-column justify-content-center align-items-center text-center vh-100">
        <div class="w-100">
            <label class="display-1 fw-bold text-uppercase mb-4">
                <span class="fw-bold color-gradient">CATALOGO</span>
            </label>
            <h3 class="mb-4">Administre a exibicao em tempo real</h3>
            <a class="btn bg-custom-gradient btn-lg px-3 py-3" href="#conteudo">Subir videos</a>
        </div>
    </div>

    <div id="conteudo" class="catalog-section d-flex flex-column align-items-center justify-content-center">
        <h2 class="fw-bold mb-4 color-gradient">Selecione o canal desejado</h2>
        <div class="my-4 col-12 col-md-4">
            <select id="filial" name="filial" class="form-select select-gradient text-center" required>
                <option value="" selected disabled>Selecione uma opcao</option>
                <option class="text-dark" value="canal1">Canal 1</option>
                <option class="text-dark" value="canal2">Canal 2</option>
                <option class="text-dark" value="canal3">Canal 3</option>
            </select>
        </div>
        <div id="videoGrid" class="row"></div>
    </div>

    <div class="convex"></div>
    <div class="catalog-info container-fluid py-5 position-relative d-flex flex-column justify-content-center align-items-center">
        <div class="container marketing mb-5">
            <div class="row mb-4">
                <div class="col-lg-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-collection-play-fill color-gradient" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="fw-bold color-gradient">Gestao de Videos</h2>
                    <p>Tenha controle total para adicionar, excluir e otimizar seu catalogo de forma eficiente.</p>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-broadcast color-gradient" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="fw-bold color-gradient">Exibicao</h2>
                    <p>Selecione canais especificos para personalizar o conteudo exibido em cada local.</p>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-controller color-gradient" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="fw-bold color-gradient">Controle</h2>
                    <p>Controle todos os videos de forma sincronizada em varias TVs.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="catalog-footer">
        <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_prisma/includes/footer.php"); ?>
    </div>

    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content custom-modal">
                <div class="modal-header custom-header">
                    <h5 class="modal-title text-white" id="videoModalLabel">Envio de Video</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light">
                    <form id="createForm" class="needs-validation" novalidate>
                        <input type="hidden" id="location" name="location">
                        <div class="mb-3">
                            <label for="video" class="form-label fw-bold">Escolha o video:</label>
                            <input type="file" id="video" name="video" class="form-control" accept="video/*" required>
                            <div class="invalid-feedback">Por favor, selecione um video.</div>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">De um titulo para o video:</label>
                            <input type="text" id="title" name="title" class="form-control" required>
                            <div class="invalid-feedback">Por favor selecione um titulo.</div>
                        </div>
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label fw-bold">Escolha a thumbnail (Opcional):</label>
                            <input type="file" id="thumbnail" name="thumbnail" class="form-control" accept="image/*">
                            <div class="invalid-feedback">Por favor, selecione uma imagem para a thumbnail.</div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn bg-custom-gradient btn-lg">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="videoPlayerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg mt-3">
            <div class="modal-content bg-dark border-2 rounded-5">
                <div class="modal-body"></div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
    <script src="/app_prisma/public/js/script.js"></script>
    <script type="module" src="/app_prisma/public/js/catalog.js"></script>
</body>

</html>
