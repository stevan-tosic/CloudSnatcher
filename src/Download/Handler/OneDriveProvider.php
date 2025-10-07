<?php

declare(strict_types=1);

namespace CodingTask\Download\Handler;

use CodingTask\Download\Handler\Dto\FileResponseDto;
use CodingTask\Download\Service\DownloadServiceInterface;
use CodingTask\Exception\DownloadException;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;

final class OneDriveProvider implements HandlerInterface
{
    public function __construct(
        private readonly DownloadServiceInterface $downloadService,
    ) {
    }

    /**
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     * @throws ServerExceptionInterface
     */
    public function download(string $url): FileResponseDto
    {
        if (!$this->downloadService->isDownloadable($url)) {
            throw new DownloadException('The provided URL is not downloadable.');
        }

        return $this->downloadService->downloadFileFromUrl($url);
    }

    public function supports(string $url): bool
    {
        $parts = parse_url($url);

        if (!isset($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);

        return 1 === preg_match('/(onedrive\.live\.com|1drv\.ms|sharepoint\.com)$/', $host);
    }
}
