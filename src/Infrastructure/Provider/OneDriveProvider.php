<?php

declare(strict_types=1);

namespace CodingTask\Download\Infrastructure\Provider;

use CodingTask\Download\Domain\Dto\FileResponseDto;
use CodingTask\Download\Domain\Exception\DownloadException;
use CodingTask\Download\Domain\Provider\ProviderInterface;
use CodingTask\Download\Infrastructure\Provider\Traits\Downloadable;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;

final class OneDriveProvider implements ProviderInterface
{
    use Downloadable;

    /**
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     * @throws ServerExceptionInterface
     */
    public function download(string $url): FileResponseDto
    {
        if (!$this->isDownloadable($url)) {
            throw new DownloadException('The provided URL is not downloadable.');
        }

        return $this->downloadFileFromUrl($url);
    }

    public function supports(string $url): bool
    {
        $parts = parse_url($url);
        if (!isset($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);

        return preg_match('/(onedrive\.live\.com|1drv\.ms|sharepoint\.com)$/', $host) === 1;
    }

}