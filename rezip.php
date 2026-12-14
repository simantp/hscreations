<?php

$sourceDir = __DIR__ . '/DEPLOYMENT_READY/main';
$outZipPath = __DIR__ . '/DEPLOYMENT_READY/hscreations_main.zip';
@unlink($outZipPath);

$zip = new ZipArchive();
$zip->open($outZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($sourceDir, RecursiveDirectoryIterator::SKIP_DOTS));
foreach ($files as $f) {
    if (!$f->isDir()) {
        $rel = substr($f->getRealPath(), strlen($sourceDir) + 1);
        $rel = str_replace('\\', '/', $rel);
        $zip->addFile($f->getRealPath(), $rel);
    }
}
$zip->close();
echo "Updated hscreations_main.zip: " . round(filesize($outZipPath)/1024/1024, 2) . " MB\n";
unlink(__FILE__);
