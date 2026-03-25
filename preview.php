<?php
require_once __DIR__ . '/config/supabase.php';

if (!isset($_GET['file']) || $_GET['file'] === '') {
    http_response_code(400);
    exit('Archivo no especificado');
}

$fileKey = $_GET['file'];

try {
    $client = supabaseClient();
    $bucket = supabaseBucket();

    $result = $client->getObject([
        'Bucket' => $bucket,
        'Key' => $fileKey,
    ]);

    header('Content-Type: ' . ($result['ContentType'] ?? 'image/jpeg'));
    echo $result['Body'];

} catch (Exception $e) {
    http_response_code(500);
    echo 'Error al cargar imagen';
}