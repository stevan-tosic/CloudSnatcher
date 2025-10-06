<?php

declare(strict_types=1);

namespace CodingTask\Download\Infrastructure\Provider;

use CodingTask\Download\Domain\Dto\FileResponseDto;
use CodingTask\Download\Domain\Exception\DownloadException;
use CodingTask\Download\Domain\Provider\ProviderInterface;
use CodingTask\Download\Infrastructure\Provider\Traits\Downloadable;

final class GoogleDriveProvider implements ProviderInterface
{
    use Downloadable;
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
        if (empty($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);
        return preg_match('/^(drive|docs)\.google\.com$/', $host) === 1;
    }
}