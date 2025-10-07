<?php

declare(strict_types=1);

namespace CodingTask\Tests\Unit\Download;


use CodingTask\Download\Downloader;
use CodingTask\Download\Handler\Dto\FileResponseDto;
use CodingTask\Download\Handler\HandlerInterface;
use CodingTask\Download\Service\DownloadServiceInterface;
use CodingTask\Download\Transformer\FileToUploadedFileTransformer;
use CodingTask\Download\Transformer\FileTransformerInterface;
use CodingTask\Exception\UnsupportedProviderException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class DownloaderTest extends TestCase
{
    private HandlerInterface&MockObject $providerMock;
    private UploadedFile&MockObject $uploaderMock;
    private FileTransformerInterface&MockObject $fileTransformerMock;
    private DownloadServiceInterface&MockObject $downloadServiceMock;

    private Downloader $downloader;
    protected function setUp(): void
    {
        $this->providerMock = $this->createMock(HandlerInterface::class);
        $this->uploaderMock = $this->createMock(UploadedFile::class);
        $this->fileTransformerMock = $this->createMock(FileTransformerInterface::class);
        $this->downloadServiceMock = $this->createMock(DownloadServiceInterface::class);

        $this->downloader = new Downloader(
            [],
            $this->fileTransformerMock
        );
    }

    public function testRegisterProviderAndDownloadSuccess(): void
    {
        $this->providerMock
            ->expects($this->once())
            ->method('supports')
            ->with('https://example.com/file')
            ->willReturn(true);

        $this->fileTransformerMock
            ->expects($this->once())
            ->method('transform')
            ->willReturn($this->uploaderMock);

        $this->providerMock
            ->expects($this->once())
            ->method('download')
            ->with('https://example.com/file')
            ->willReturn(new FileResponseDto(
                '/path/to/file',
                'file.txt',
                'text/plain'
            ));

        $this->downloader->registerProvider($this->providerMock);

        $this->assertSame(
            $this->uploaderMock,
            $this->downloader->downloadFromUrl('https://example.com/file'));
    }

    public function testDownloadThrowsExceptionWhenNoProviderSupports(): void
    {
        $this->expectException(UnsupportedProviderException::class);

        $this->providerMock
            ->expects($this->once())
            ->method('supports')
            ->with('https://unsupported.com/file')
            ->willReturn(false);

        $this->downloader->registerProvider($this->providerMock);
        $this->downloader->downloadFromUrl('https://unsupported.com/file');
    }
}