<?php

declare(strict_types=1);

namespace CodingTask\Download\Handler\Dto;

readonly class FileResponseDto
{
    public function __construct(
        public string $path,
        public string $name,
        public ?string $type = null,
    ) {
    }
}
