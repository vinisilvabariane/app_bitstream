<?php
header("Content-Type: application/json");
$directory = $_SERVER["DOCUMENT_ROOT"] . "/pages/videos/";
$videos = glob($directory . "*.mp4");

if (!$videos) {
    echo json_encode(["success" => false, "message" => "Nenhum vídeo encontrado."]);
    exit;
}

$videos = array_slice($videos, 0, 5);
$videoURLs = array_map(fn($video) => "/pages/videos/" . basename($video) . "?t=" . time(), $videos);
echo json_encode(["success" => true, "videos" => $videoURLs]);