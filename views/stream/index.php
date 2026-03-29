<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" sizes="16x16" href="/app_bitstream/public/img/play.svg">
    <title>Bitstream - Stream</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="/app_bitstream/public/css/style.css">
</head>

<body class="d-flex flex-column min-vh-100 bg-main text-white">
    <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_bitstream/includes/navbar.php"); ?>

    <div class="hero-bitstream d-flex flex-column justify-content-center align-items-center text-center vh-100">
        <div class="w-100">
            <label class="display-1 fw-bold text-uppercase mb-4">
                <span class="fw-bold color-gradient">STREAM</span>
            </label>
            <h3 class="mb-4">Exiba os vídeos onde quiser</h3>
            <a class="btn bg-custom-gradient btn-lg px-3 py-3" href="#conteudo">Assistir</a>
        </div>
    </div>

    <div class="convex"></div>
    <div id="conteudo" class="bg-white container-fluid d-flex flex-column align-items-center justify-content-center my-auto text-center pt-5">
        <div class="mt-3 col-12 col-md-4">
            <h2 class="fw-bold mb-3 color-gradient">Selecione o canal desejado</h2>
            <select id="filial" name="filial" class="form-select select-gradient text-center" required>
                <option value="" selected disabled>Selecione uma opção</option>
                <option value="canal1">Canal 1</option>
                <option value="canal2">Canal 2</option>
                <option value="canal3">Canal 3</option>
            </select>
        </div>
        <div class="mt-3 col-12 col-md-6 col-lg-8">
            <video id="videoPlayer" class="rounded-5 w-100 h-auto" controls></video>
        </div>
        <div style="width: 100%; height: 20px;"></div>
        <div class="container marketing mb-5">
            <div class="row mb-4 d-flex justify-content-center">
                <div class="col-12 text-center">
                    <i class="fas fa-video fa-5x color-gradient"></i>
                </div>
            </div>
            <div class="row mb-4 d-flex justify-content-center align-items-center text-dark">
                <div class="col-lg-5 text-center">
                    <h2 class="fw-bold color-gradient">Sistema de Streaming</h2>
                    <p>Gerenciamento de vídeos para exibição em múltiplas TVs</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white text-dark">
        <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_bitstream/includes/footer.php"); ?>
    </div>

    <script src="/app_bitstream/public/js/app-config.js.php"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
    <script src="/app_bitstream/public/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="module" src="/app_bitstream/public/js/stream.js"></script>
</body>

</html>
