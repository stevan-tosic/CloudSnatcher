<?php

declare(strict_types=1);

namespace CodingTask\Tests\Integration\Download;

use CodingTask\Download\Downloader;
use CodingTask\Download\Transformer\FileToUploadedFileTransformer;
use CodingTask\Exception\UnsupportedProviderException;
use PHPUnit\Framework\TestCase;

class DownloaderTest extends TestCase
{
    protected Downloader $downloader;

    protected function setUp(): void
    {
        $this->downloader = new Downloader(
            [],
            new FileToUploadedFileTransformer(),
        );
    }

    public function testUnsupportedProviderExceptionIsThrown(): void
    {
        $this->expectException(UnsupportedProviderException::class);
        $this->expectExceptionMessage('No provider found for the given URL.');

        $this->downloader->downloadFromUrl(
            'https://1drv.ms/b/not_a_real_file',
        );
    }
}
