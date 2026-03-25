<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Aws\S3\S3Client;

function loadEnv($path)
{
    if (!file_exists($path)) {
        throw new Exception('.env no encontrado');
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) {
            continue;
        }

        [$key, $value] = array_pad(explode('=', $line, 2), 2, null);

        if ($key !== null && $value !== null) {
            $_ENV[trim($key)] = trim($value);
        }
    }
}

loadEnv(__DIR__ . '/../.env');

function supabaseClient(): S3Client
{
    return new S3Client([
        'version' => 'latest',
        'region' => $_ENV['SUPABASE_S3_REGION'],
        'endpoint' => $_ENV['SUPABASE_S3_ENDPOINT'],
        'use_path_style_endpoint' => true,
        'credentials' => [
            'key' => $_ENV['SUPABASE_S3_KEY'],
            'secret' => $_ENV['SUPABASE_S3_SECRET'],
        ],
    ]);
}

function supabaseBucket(): string
{
    return $_ENV['SUPABASE_S3_BUCKET'];
}