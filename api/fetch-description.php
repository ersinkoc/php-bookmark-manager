<?php

if (!isset($_GET['url'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'URL parameter is required']);
    exit;
}

$url = $_GET['url'];

if (!filter_var($url, FILTER_VALIDATE_URL)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid URL']);
    exit;
}

require_once __DIR__ . '/../src/Helpers/UrlHelper.php';

$description = UrlHelper::fetchDescription($url);

header('Content-Type: application/json');
echo json_encode(['description' => $description]);