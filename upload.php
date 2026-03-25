<?php
require_once __DIR__ . '/config/supabase.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) 
    {
        $message = 'Error al recibir el archivo.';
    } else {
        try {
            $client = supabaseClient();
            $bucket = supabaseBucket();

            $tmpPath = $_FILES['file']['tmp_name'];
            $originalName = basename($_FILES['file']['name']);
            $mimeType = mime_content_type($tmpPath) ?: 'application/octet-stream';

            $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);

            $client->putObject([
                'Bucket' => $bucket,
                'Key' => $safeName,
                'Body' => fopen($tmpPath, 'rb'),
                'ContentType' => $mimeType,
            ]);

            $message = 'Archivo subido correctamente.';
        } catch (Exception $e) {
            $message = 'Error al subir: ' . $e->getMessage();
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<h1>Subir archivo</h1>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="upload.php" method="POST" enctype="multipart/form-data">
    <label for="file">Selecciona un archivo:</label><br><br>
    <input type="file" name="file" id="file" required>
    <br><br>
    <button type="submit">Subir</button>
</form>

<?php include 'includes/footer.php'; ?>