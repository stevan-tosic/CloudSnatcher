<?php

declare(strict_types=1);

namespace CodingTask\Download\Service;

use CodingTask\Download\Handler\Dto\FileResponseDto;

interface DownloadServiceInterface
{
    public function isDownloadable(string $url): bool;

    public function downloadFileFromUrl(string $url): FileResponseDto;
}
