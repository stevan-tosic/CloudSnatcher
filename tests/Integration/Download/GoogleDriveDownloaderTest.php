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

    //https://www.docdroid.net/file/download/i0xz3I7/fake-cv-pdf.pdf?e=1759841195&s=a00bf83297d35a06a96425a9f7fdb2f5

    public function testDownloadGoogleDrivePublicFileSuccessfully(): void
    {
        $result = $this->downloader->downloadFromUrl(
            'https://drive.google.com/file/d/1CNxI7yZ8d8vw0lGy3ghb21W0ZljE2SD1/view?usp=sharing',
        );

        $this->assertNotEmpty($result);
    }

    public function testDownloadGoogleDrivePublicFileIsNotDownloadable(): void
    {
        $this->expectException(DownloadException::class);
        $this->expectExceptionMessage('The provided URL is not downloadable.');

        $this->downloader->downloadFromUrl(
            'https://drive.google.com/file/not_a_real_file',
        );
    }
}
