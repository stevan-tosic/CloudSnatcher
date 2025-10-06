<?php

declare(strict_types=1);

namespace CodingTask\Download;

use CodingTask\Download\Application\DownloadManager;
use CodingTask\Download\Infrastructure\Provider\HttpUrlProvider;

final class Download
{
    public static function createDefault(): DownloadManager
    {
        $downloadManager = new DownloadManager();
        $downloadManager->registerProvider(new HttpUrlProvider());

        return $downloadManager;

    }
}