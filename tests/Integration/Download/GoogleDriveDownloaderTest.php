<?php

declare(strict_types=1);

namespace CodingTask\Tests\Integration\Download;


use CodingTask\Download\Downloader;
use CodingTask\Exception\DownloadException;
use PHPUnit\Framework\TestCase;

class GoogleDriveDownloaderTest extends TestCase
{
    protected Downloader $downloader;
    protected function setUp(): void
    {
        require_once __DIR__ . '/../../../bootstrap_container.php';
        $container = build_container();

        $this->downloader = $container->get(Downloader::class);
    }

    public function testDownloadGoogleDrivePublicFileIsNotDownloadable(): void
    {
        $this->expectException(DownloadException::class);
        $this->expectExceptionMessage('The provided URL is not downloadable.');

        $this->downloader->downloadFromUrl(
            'https://drive.google.com/file/not_a_real_file'
        );
    }

}
