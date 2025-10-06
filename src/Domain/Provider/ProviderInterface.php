<?php

declare(strict_types=1);

namespace CodingTask\Download\Domain\Provider;

use CodingTask\Download\Domain\Dto\FileResponseDto;
use CodingTask\Download\Domain\Exception\DownloadException;

interface ProviderInterface
{
    /**
     * Downloads the file and returns it as an UploadedFile.
     *
     * @throws DownloadException
     */
    public function download(string $url): FileResponseDto;

    /**
     * Checks if this provider supports the given URL.
     */
    public function supports(string $url): bool;
}
