<?php

declare(strict_types=1);

namespace CodingTask\Download\Transformer;

use CodingTask\Download\Handler\Dto\FileResponseDto;
use Stringable;

interface FileTransformerInterface
{
    public function transform(FileResponseDto $responseDto): Stringable;
}
