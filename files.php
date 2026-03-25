<?php
require_once __DIR__ . '/config/supabase.php';

$files = [];
$error = '';

try {
    $client = supabaseClient();
    $bucket = supabaseBucket();

    $result = $client->listObjectsV2([
        'Bucket' => $bucket,
    ]);

    $files = $result['Contents'] ?? [];
} catch (Exception $e) {
    $error = 'Error al listar archivos: ' . $e->getMessage();
}
?>

<?php include 'includes/header.php'; ?>

<h1>Archivos almacenados</h1>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (empty($files)): ?>
    <p>No hay archivos en el bucket.</p>
<?php else: ?>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Tamaño (bytes)</th>
                <th>Última modificación</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($files as $file): ?>
                <tr>
                    <td>
                        <?php
                            $fileName = $file['Key'];
                            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                        ?>

                        <?php if ($isImage): ?>
                            <img src="preview.php?file=<?= urlencode($fileName) ?>" width="100" style="border-radius:8px;">
                            <br>
                            <?= htmlspecialchars($fileName) ?>
                        <?php else: ?>
                            <?= htmlspecialchars($fileName) ?>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars((string)$file['Size']) ?></td>
                    <td><?= htmlspecialchars($file['LastModified']->format('Y-m-d H:i:s')) ?></td>
                    <td>
                        <a href="download.php?file=<?= urlencode($file['Key']) ?>">Descargar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>