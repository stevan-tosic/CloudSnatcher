<?php

declare(strict_types=1);

namespace CodingTask\Download\Handler;

use CodingTask\Download\Handler\Dto\FileResponseDto;
use CodingTask\Download\Service\DownloadServiceInterface;
use CodingTask\Exception\UnsupportedUrlException;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;

final class GoogleDriveProvider implements HandlerInterface
{
    public function __construct(
        private readonly DownloadServiceInterface $downloadService,
    ) {
    }

    /**
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function download(string $url): FileResponseDto
    {
        $exportUrl = $this->normalize($url);

        if (!$this->downloadService->isDownloadable($exportUrl)) {
            throw new UnsupportedUrlException('The provided URL is not downloadable.');
        }

        return $this->downloadService->downloadFileFromUrl($exportUrl);
    }

    private function normalize(string $url): string
    {
        // /file/d/{id}/view
        if (preg_match('#/file/d/([^/]+)/#', $url, $m)) {
            return 'https://drive.google.com/uc?export=download&id='.$m[1];
        }

        // open?id={id}
        if (preg_match('#[?&]id=([A-Za-z0-9_-]+)#', $url, $m)) {
            return 'https://drive.google.com/uc?export=download&id='.$m[1];
        }

        return $url;
    }

    public function supports(string $url): bool
    {
        $parts = parse_url($url);

        if (empty($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);

        return 1 === preg_match('/^(drive|docs)\.google\.com$/', $host);
    }
}
