<?php

declare(strict_types=1);

namespace CodingTask\Download\Tests\Unit\Application;

use CodingTask\Download\Application\DownloadManager;
use CodingTask\Download\Domain\Exception\UnsupportedProviderException;
use CodingTask\Download\Domain\Provider\ProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class DownloadManagerTest extends TestCase
{
    private ProviderInterface&MockObject $providerMock;
    private UploadedFile&MockObject $uploaderMock;
    private DownloadManager $downloadManager;
    protected function setUp(): void
    {
        $this->providerMock = $this->createMock(ProviderInterface::class);
        $this->uploaderMock = $this->createMock(UploadedFile::class);

        $this->downloadManager = new DownloadManager();
    }

    /**
     * @throws UnsupportedProviderException
     */
    public function testRegisterProviderAndDownloadSuccess()
    {
        $this->providerMock
            ->expects($this->once())
            ->method('supports')
            ->with('https://example.com/file')
            ->willReturn(true);

        $this->providerMock
            ->expects($this->once())
            ->method('download')
            ->willReturn($this->uploaderMock);

        $this->downloadManager->registerProvider($this->providerMock);

        $this->assertInstanceOf(
            UploadedFile::class,
            $this->downloadManager->downloadFromUrl('https://example.com/file'));
    }

    public function testDownloadThrowsExceptionWhenNoProviderSupports()
    {
        $this->expectException(UnsupportedProviderException::class);

        $this->providerMock
            ->expects($this->once())
            ->method('supports')
            ->with('https://unsupported.com/file')
            ->willReturn(false);

        $this->downloadManager->registerProvider($this->providerMock);
        $this->downloadManager->downloadFromUrl('https://unsupported.com/file');
    }
}