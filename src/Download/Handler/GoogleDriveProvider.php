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
     * @throws ClientExceptionInterface|UnsupportedUrlException|RedirectionExceptionInterface|ServerExceptionInterface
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
        $baseUrl = 'https://drive.google.com';

        if (preg_match('#/(file|document|spreadsheets|presentation)/d/([^/]+)/#', $url, $m)) {
            return match ($m[1]) {
                'file' => $baseUrl . '/uc?export=download&id=' . $m[2],
                'document' => $baseUrl . '/document/d/' . $m[2] . '/export?format=pdf',
                'spreadsheets' => $baseUrl . '/spreadsheets/d/' . $m[2] . '/export?format=xlsx',
                'presentation' => $baseUrl . '/presentation/d/' . $m[2] . '/export?format=pptx',
            };
        }

        if (preg_match('#[?&]id=([A-Za-z0-9_-]+)#', $url, $m)) {
            return $baseUrl . '/uc?export=download&id=' . $m[1];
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
