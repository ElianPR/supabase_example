<?php
require_once __DIR__ . '/config/supabase.php';

if (!isset($_GET['file']) || $_GET['file'] === '') {
    die('Archivo no especificado.');
}

$fileKey = $_GET['file'];

try {
    $client = supabaseClient();
    $bucket = supabaseBucket();

    $result = $client->getObject([
        'Bucket' => $bucket,
        'Key' => $fileKey,
    ]);

    header('Content-Description: File Transfer');
    header('Content-Type: ' . ($result['ContentType'] ?? 'application/octet-stream'));
    header('Content-Disposition: attachment; filename="' . basename($fileKey) . '"');
    header('Content-Length: ' . $result['ContentLength']);

    echo $result['Body'];
    exit;
} catch (Exception $e) {
    die('Error al descargar: ' . $e->getMessage());
}