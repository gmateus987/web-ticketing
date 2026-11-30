<?php

require_once __DIR__ . '/../src/Router.php';

try {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $version = getenv('APP_VERSION');
    $response = handleRequest($path, $version);

    http_response_code($response['status']);
    header('Content-Type: ' . $response['contentType']);

    echo $response['body'];
} catch (\Exception $e) {
    $errorLogFolder = getenv('ERROR_FOLDER');
    $logFilename = date('Y-m-d') . '-errors.log';

    http_response_code(500);
    header('Content-Type: text/plain');
    error_log($e->getMessage() . PHP_EOL, 3, "{$errorLogFolder}/{$logFilename}");

    echo "Erro inesperado no servidor!";
}
