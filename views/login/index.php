<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" sizes="16x16" href="/app_bitstream/public/img/play.svg">
    <title>Bitstream - Login</title>
    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="/app_bitstream/public/css/style.css">
    <style>
        body.login-page {
            background:
                radial-gradient(circle at top left, rgba(18, 230, 255, 0.22) 0%, transparent 35%),
                radial-gradient(circle at bottom right, rgba(58, 160, 255, 0.28) 0%, transparent 40%),
                linear-gradient(135deg, #040b14 0%, #0b1d31 45%, #123250 100%);
            background-attachment: fixed;
        }

        .login-card {
            background: rgba(10, 22, 36, 0.88) !important;
            border-radius: 20px !important;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 24px 60px rgba(3, 10, 27, 0.45);
            backdrop-filter: blur(10px);
            min-height: 460px;
            padding: 3rem 2.5rem !important;
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<body class="login-page text-white d-flex flex-column justify-content-center align-items-center min-vh-100">
    <div class="container d-flex justify-content-center">
        <div class="card text-white p-4 col-lg-4 col-md-8 col-sm-12 login-card">
            <h1 class="d-flex align-items-center justify-content-center mb-4">
                <img src="/app_bitstream/public/img/play.svg" width="40" class="mx-2">
                <span class="fw-bold color-gradient">Bitstream</span>
            </h1>
            <form id="login">
                <label for="username" class="form-label">Usuário</label>
                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="bx bx-sm bx-user"></i>
                    </span>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Insira seu usuário" required>
                </div>
                <label for="password" class="form-label">Senha</label>
                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="bx bx-sm bx-key"></i>
                    </span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Insira sua senha" required>
                    <button class="btn btn-light d-flex align-items-center" type="button" id="toggle-type">
                        <i class="bx bx-low-vision bx-sm" id="toggle-icon"></i>
                    </button>
                </div>
                <button type="submit" class="btn btn-default bg-custom-gradient w-100 mt-3">Entrar</button>
            </form>
        </div>
    </div>

    <!-- Modal de Recuperação de Senha -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header">
                    <h5 class="modal-title" id="forgotPasswordModalLabel">Recuperação de Senha</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Digite seu e-mail para receber um link de redefinição de senha.</p>
                    <input type="email" class="form-control" id="recoveryEmail" placeholder="Digite seu e-mail" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="sendRecoveryEmail">Enviar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rodapé -->
    <div class="mt-2">
        <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/app_bitstream/includes/footer.php"); ?>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script src="/app_bitstream/public/js/login.js"></script>
</body>

</html>
