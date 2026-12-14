<?php

ini_set('memory_limit', '1024M');
set_time_limit(300);

$sourceDir = __DIR__ . '/DEPLOYMENT_READY/main';
$outZipPath = __DIR__ . '/DEPLOYMENT_READY/hscreations_main.zip';
@unlink($outZipPath);

echo "Starting zip creation...\n";
$zip = new ZipArchive();
if ($zip->open($outZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("Cannot open zip file\n");
}

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($sourceDir, RecursiveDirectoryIterator::SKIP_DOTS));
$count = 0;
foreach ($files as $name => $file) {
    if (!$file->isDir()) {
        $filePath = $file->getRealPath();
        $relativePath = substr($filePath, strlen($sourceDir) + 1);
        $relativePath = str_replace('\\', '/', $relativePath);
        $zip->addFile($filePath, $relativePath);
        $count++;
    }
}

echo "Added $count files. Closing zip...\n";
$zip->close();
echo "Done! Zip size: " . round(filesize($outZipPath) / 1024 / 1024, 2) . " MB\n";
unlink(__FILE__);
