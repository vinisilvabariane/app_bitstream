<?php
header('Content-Type: application/javascript; charset=UTF-8');

$appBasePath = getenv('APP_BASE_PATH') ?: '/app_bitstream';
$mqttProtocol = getenv('MQTT_PROTOCOL') ?: ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'wss' : 'ws');
$mqttHost = getenv('MQTT_HOST') ?: explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0];
$mqttPort = getenv('MQTT_PORT') ?: '9001';
$mqttPath = getenv('MQTT_PATH') ?: '';
$mqttUsername = getenv('MQTT_USERNAME') ?: '';
$mqttPassword = getenv('MQTT_PASSWORD') ?: '';

echo 'window.BITSTREAM_CONFIG = ' . json_encode([
    'appBasePath' => $appBasePath,
    'mqtt' => [
        'protocol' => $mqttProtocol,
        'host' => $mqttHost,
        'port' => $mqttPort,
        'path' => $mqttPath,
        'username' => $mqttUsername,
        'password' => $mqttPassword,
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';';
