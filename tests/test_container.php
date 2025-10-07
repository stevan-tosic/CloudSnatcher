<?php

use CodingTask\Download\Downloader;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../bootstrap_container.php';

$container = build_container();

$downloader = $container->get(Downloader::class);

if ($downloader instanceof Downloader) {
    echo "Downloader service is working.\n";
} else {
    echo "Downloader service failed.\n";
}
