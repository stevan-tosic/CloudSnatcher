<?php

declare(strict_types=1);

namespace CodingTask\Download\Handler;

use CodingTask\Download\Handler\Dto\FileResponseDto;
use CodingTask\Exception\DownloadException;

interface HandlerInterface
{
    /**
     * @throws DownloadException
     */
    public function download(string $url): FileResponseDto;

    public function supports(string $url): bool;
}
