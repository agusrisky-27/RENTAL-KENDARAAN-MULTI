<?php

use Doctrine\ORM\Tools\Setup;
use Doctrine\ORM\EntityManager;

require_once __DIR__ . '/../vendor/autoload.php';

// Kunci JWT wajib dari environment. Tidak ada nilai cadangan, supaya kunci tidak ikut ter-commit.
$jwtSecret = (string) getenv('JWT_SECRET');
if (strlen($jwtSecret) < 32) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Environment variable JWT_SECRET belum diisi atau kurang dari 32 karakter.',
    ]);
    exit(1);
}
define('JWT_SECRET', $jwtSecret);
define('JWT_EXPIRE', 86400);

function getEM(): EntityManager
{
    $proxyDir = __DIR__ . '/../proxies';
    if (!is_dir($proxyDir)) {
        mkdir($proxyDir, 0777, true);
    }

    $config = Setup::createAttributeMetadataConfiguration(
        [__DIR__ . '/../src/Entity'],
        true,
        $proxyDir
    );

    return EntityManager::create([
        'driver'   => 'pdo_mysql',
        'host'     => 'localhost',
        'dbname'   => 'rental_kendaraan',
        'user'     => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
    ], $config);
}