<?php

declare(strict_types=1);

namespace CodingTask\Download\Infrastructure\Provider;

use CodingTask\Download\Domain\Dto\FileResponseDto;
use CodingTask\Download\Domain\Exception\DownloadException;
use CodingTask\Download\Domain\Provider\ProviderInterface;
use CodingTask\Download\Infrastructure\Provider\Traits\Downloadable;

final class HttpUrlProvider implements ProviderInterface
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
        $path = parse_url($url, PHP_URL_PATH);
        if ($path) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $knownExtensions = [
                'pdf','jpg','jpeg','png','gif','zip','rar','txt',
                'doc','docx','xls','xlsx','csv','mp3','mp4','mov'
            ];

            if (in_array($ext, $knownExtensions, true)) {
                return true;
            }
        }

        $headers = @get_headers($url, 1);
        if (!$headers) {
            return false; // not reachable or invalid
        }

        // Content-Type check (most reliable)
        if (isset($headers['Content-Type'])) {
            $type = is_array($headers['Content-Type']) ? $headers['Content-Type'][0] : $headers['Content-Type'];
            if (preg_match('/^(application|image|audio|video|text)\//', $type)) {
                return true;
            }
        }

        if (isset($headers['Content-Disposition']) && str_contains(strtolower($headers['Content-Disposition']), 'attachment')) {
            return true;
        }

        return false;
    }
}