<?php

declare(strict_types=1);

namespace CodingTask\Download\Handler;

use CodingTask\Download\Handler\Dto\FileResponseDto;
use CodingTask\Download\Service\DownloadServiceInterface;
use CodingTask\Exception\DownloadException;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

final class GoogleDriveProvider implements HandlerInterface
{
    public function __construct(
        private readonly DownloadServiceInterface $downloadService,
    ) {
    }

    /**
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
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
        if (empty($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);
        return preg_match('/^(drive|docs)\.google\.com$/', $host) === 1;
    }
}