<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_bitstream/configs/authenticator.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" sizes="16x16" href="/app_bitstream/public/img/play.svg">
    <title>Bitstream - Home</title>
    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/app_bitstream/public/css/style.css">
    <link rel="stylesheet" href="/app_bitstream/public/css/buttons.css">
    <style>
        .home-logo-reveal {
            width: 140px;
            opacity: 0;
            transition: opacity 1s ease-in-out, transform 1s ease-in-out;
            transform: translateY(18px) scale(0.92);
        }

        .home-logo-reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100 bg-main text-white">

    <!-- Loader -->
    <div id="loader" class="loader-container">
        <div class="loader"></div>
    </div>

    <!-- Cabeçalho e Navegação -->
    <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_bitstream/includes/navbar.php"); ?>

    <!-- Container de título -->
    <div class="hero-bitstream d-flex flex-column justify-content-center align-items-center text-center vh-100">
        <div class="w-100">
            <label class="display-1 fw-bold text-uppercase mb-4">
                <span class="fw-bold color-gradient">Bitstream</span>
            </label>
            <h3 class="mb-4">Sistema de controle de vídeos e conteúdo multimídia</h3>
            <a class="btn bg-custom-gradient btn-lg px-3 py-3" href="#start">Conheça o Sistema</a>
        </div>
    </div>

    <!-- Container de Bem-Vindo! -->
    <div class="convex"></div>
    <div id="start">
        <div class="container-fluid bg-white text-dark py-5 position-relative d-flex flex-column justify-content-center align-items-center">
            <div class="row justify-content-center text-center mb-3">
                <div class="col-lg-10 mb-4">
                    <h2 class="fw-bold mb-3 color-gradient">Seja Bem-Vindo(a) ao Bitstream</h2>
                    <p class="lead">Explore as funcionalidades do nosso sistema para controle de vídeos e conteúdo multimídia.</p>
                </div>
            </div>
            <img src="/app_bitstream/public/img/play.svg" alt="Logo Bitstream" class="mb-5 decorative-img home-logo-reveal">
            <div class="row justify-content-center align-items-center mb-5">
                <div class="col-md-4 col-lg-5 d-flex justify-content-center">
                    <p class="lead mb-0 text-center">
                        Decida em qual filial você quer subir os vídeos desejados. Separe o conteúdo diversificando e personalizando as campanhas de divulgação
                    </p>
                </div>
                <div class="col-md-4 col-lg-3 d-flex justify-content-center">
                    <i class="fas fa-map-marker-alt color-gradient" style="font-size: 100px;"></i>
                </div>
            </div>
            <div class="row justify-content-center align-items-center mb-5">
                <div class="col-md-4 col-lg-3 d-flex justify-content-center">
                    <i class="fas fa-video color-gradient" style="font-size: 100px;"></i>
                </div>
                <div class="col-md-4 col-lg-5 d-flex justify-content-center">
                    <p class="lead mb-0 text-center">
                        Selecione o conteúdo desejado e defina sua prioridade. O sistema garante exibição sincronizada em todas as telas, com vídeos de maior prioridade sendo exibidos primeiro</p>
                </div>
            </div>
            <div class="row justify-content-center align-items-center mb-5">
                <div class="col-md-4 col-lg-5 d-flex justify-content-center">
                    <p class="lead mb-0 text-center">
                        Suba vídeos diretamente para o nosso sistema e transmita suas divulgações e campanhas simultaneamente em tempo real para todas as três filiais
                    </p>
                </div>
                <div class="col-md-4 col-lg-3 d-flex justify-content-center">
                    <i class="fas fa-upload color-gradient" style="font-size: 100px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="concave"></div>

    <!-- Carrossel -->
    <div class="container-fluid d-flex flex-column align-items-center justify-content-center my-auto text-center pt-5">
        <div class="col-md-12 col-lg-9 px-0">
            <h2 class="fw-bold mb-4 color-gradient">Você no controle!</h2>
            <div id="carousel" class="carousel slide">
                <div class="carousel-inner rounded-5">
                    <div class="carousel-item active">
                        <img src="/app_bitstream/public/img/valores-multi/page-1.png" class="d-block w-100" alt="Imagem 1" style="height: 80vh; width: 100%; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="/app_bitstream/public/img/valores-multi/page-2.jpg" class="d-block w-100" alt="Imagem 2" style="height: 80vh; width: 100%; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="/app_bitstream/public/img/valores-multi/page-3.png" class="d-block w-100" alt="Imagem 3" style="height: 80vh; width: 100%; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="/app_bitstream/public/img/valores-multi/page-4.jpg" class="d-block w-100" alt="Imagem 4" style="height: 80vh; width: 100%; object-fit: cover;">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <!-- Container de função -->
        <div style="width: 100%; height: 100px;"></div>
        <div class="container marketing mb-5">
            <div class="row mb-4">
                <div class="col-lg-4">
                    <rect width="100%" height="100%" fill="var(--bs-secondary-color)" />
                    <h2 class="fw-bold color-gradient">Catálogo</h2>
                    <p>Controle de catálogo de vídeos por filial, ordem e prioridade de exibição, exclusão e adição de vídeos.</p>
                </div>
                <div class="col-lg-4">
                    <rect width="100%" height="100%" fill="var(--bs-secondary-color)" />
                    <h2 class="fw-bold color-gradient">Streaming</h2>
                    <p>Exibição dos vídeos adicionados de acordo com ordem estabelecida no catálogo, exibição por filial selecionada.</p>
                </div>
                <div class="col-lg-4">
                    <rect width="100%" height="100%" fill="var(--bs-secondary-color)" />
                    <h2 class="fw-bold color-gradient">Controle Remoto</h2>
                    <p>Controle simultâneo da exibição dos vídeos, play e pause de todos os vídeos ao mesmo tempo.</p>
                </div>
            </div>
        </div>

        <!-- Caixa de Feedback
        <div style="width: 100%; height: 60px;"></div>
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-4 color-gradient">Dê-nos seu Feedback ou Sugestão</h3>
                <form action="mailto:vinicius.bariane@grupomulti.com.br" method="post" enctype="text/plain">
                    <div class="email-icon-container text-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="blue" viewBox="0 0 24 24" width="40" height="40">
                            <path d="M14.2199 21.63C13.0399 21.63 11.3699 20.8 10.0499 16.83L9.32988 14.67L7.16988 13.95C3.20988 12.63 2.37988 10.96 2.37988 9.78001C2.37988 8.61001 3.20988 6.93001 7.16988 5.60001L15.6599 2.77001C17.7799 2.06001 19.5499 2.27001 20.6399 3.35001C21.7299 4.43001 21.9399 6.21001 21.2299 8.33001L18.3999 16.82C17.0699 20.8 15.3999 21.63 14.2199 21.63ZM7.63988 7.03001C4.85988 7.96001 3.86988 9.06001 3.86988 9.78001C3.86988 10.5 4.85988 11.6 7.63988 12.52L10.1599 13.36C10.3799 13.43 10.5599 13.61 10.6299 13.83L11.4699 16.35C12.3899 19.13 13.4999 20.12 14.2199 20.12C14.9399 20.12 16.0399 19.13 16.9699 16.35L19.7999 7.86001C20.3099 6.32001 20.2199 5.06001 19.5699 4.41001C18.9199 3.76001 17.6599 3.68001 16.1299 4.19001L7.63988 7.03001Z" />
                        </svg>
                    </div>
                    <div class="row justify-content-center mb-3">
                        <textarea class="form-control" id="feedback" name="feedback" rows="6" style="width: 800px;" required></textarea>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        <button class="btn-5">
                            <div class="outline"></div>
                            <div class="state state--default">
                                <div class="icon">
                                    <svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g style="filter: url(#shadow)">
                                            <path d="M14.2199 21.63C13.0399 21.63 11.3699 20.8 10.0499 16.83L9.32988 14.67L7.16988 13.95C3.20988 12.63 2.37988 10.96 2.37988 9.78001C2.37988 8.61001 3.20988 6.93001 7.16988 5.60001L15.6599 2.77001C17.7799 2.06001 19.5499 2.27001 20.6399 3.35001C21.7299 4.43001 21.9399 6.21001 21.2299 8.33001L18.3999 16.82C17.0699 20.8 15.3999 21.63 14.2199 21.63ZM7.63988 7.03001C4.85988 7.96001 3.86988 9.06001 3.86988 9.78001C3.86988 10.5 4.85988 11.6 7.63988 12.52L10.1599 13.36C10.3799 13.43 10.5599 13.61 10.6299 13.83L11.4699 16.35C12.3899 19.13 13.4999 20.12 14.2199 20.12C14.9399 20.12 16.0399 19.13 16.9699 16.35L19.7999 7.86001C20.3099 6.32001 20.2199 5.06001 19.5699 4.41001C18.9199 3.76001 17.6599 3.68001 16.1299 4.19001L7.63988 7.03001Z" fill="currentColor"></path>
                                        </g>
                                    </svg>
                                </div>
                                <p><span style="--i: 0">S</span><span style="--i: 1">e</span><span style="--i: 2">n</span><span style="--i: 3">d</span></p>
                            </div>
                            <div class="state state--sent">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" height="1em" width="1em" stroke-width="0.5px" stroke="black">
                                        <g style="filter: url(#shadow)">
                                            <path fill="currentColor" d="M12 22.75C6.07 22.75 1.25 17.93 1.25 12C1.25 6.07 6.07 1.25 12 1.25C17.93 1.25 22.75 6.07 22.75 12C22.75 17.93 17.93 22.75 12 22.75ZM12 2.75C6.9 2.75 2.75 6.9 2.75 12C2.75 17.1 6.9 21.25 12 21.25C17.1 21.25 21.25 17.1 21.25 12C21.25 6.9 17.1 2.75 12 2.75Z"></path>
                                            <path fill="currentColor" d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7795 8.57005C16.0695 8.28005 16.5495 8.28005 16.8395 8.57005C17.1295 8.86005 17.1295 9.34005 16.8395 9.63005L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"></path>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div> -->

    </div>

    <!-- Rodapé -->
    <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_bitstream/includes/footer.php"); ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script src="/app_bitstream/public/js/script.js"></script>
    <script src="/app_bitstream/public/js/email.js"></script>
    <script>
        window.onload = function() {
            setTimeout(function() {
                document.getElementById('loader').style.display = 'none';
            }, 1500);
        };
    </script>
</body>

</html>
