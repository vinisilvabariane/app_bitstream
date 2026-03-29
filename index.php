<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    if (!isset($_SESSION["logado"])) {
        session_destroy();
        header("location: /app_bitstream/views/catalog/");
    } else {
        header("location: /app_bitstream/views/login/");
    }
}
