<?php
/**
 * Auto-Extractor for vendor.zip on deployment
 */
$secret = isset($_GET['key']) ? $_GET['key'] : '';
$expectedSecret = 'deploy_secret_amelia';

if ($secret !== $expectedSecret) {
    http_response_code(403);
    die('Forbidden');
}

$zipFile = __DIR__ . '/../vendor.zip';
$targetDir = __DIR__ . '/../';

if (!file_exists($zipFile)) {
    echo "No vendor.zip found to extract.\n";
    exit;
}

$zip = new ZipArchive();
if ($zip->open($zipFile) === TRUE) {
    $zip->extractTo($targetDir);
    $zip->close();
    @unlink($zipFile);
    echo "SUCCESS: vendor.zip extracted successfully!\n";
} else {
    http_response_code(500);
    echo "ERROR: Failed to extract vendor.zip\n";
}
