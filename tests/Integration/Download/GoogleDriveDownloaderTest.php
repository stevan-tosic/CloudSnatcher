<?php

declare(strict_types=1);

namespace CodingTask\Tests\Integration\Download;

use CodingTask\Download\Downloader;
use CodingTask\Exception\DownloadException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class GoogleDriveDownloaderTest extends TestCase
{
    protected Downloader $downloader;

    protected function setUp(): void
    {
        require_once __DIR__ . '/../../../bootstrap_container.php';
        $container = build_container();

        $this->downloader = $container->get(Downloader::class);
    }

    public function testDownloadGoogleDrivePublicFileSuccessfully(): void
    {
        $result = $this->downloader->downloadFromUrl(
            'https://drive.google.com/file/d/1CNxI7yZ8d8vw0lGy3ghb21W0ZljE2SD1/view?usp=sharing',
        );

        $this->assertNotEmpty($result);
        $this->assertInstanceOf(UploadedFile::class, $result);
        $this->assertSame('fake CV.pdf', $result->getClientOriginalName());
        $this->assertSame('application/pdf', $result->getMimeType());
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
