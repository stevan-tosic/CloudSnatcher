<?php

declare(strict_types=1);

namespace CodingTask\Download\Transformer;


use CodingTask\Download\Handler\Dto\FileResponseDto;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class FileToUploadedFileTransformer implements FileTransformerInterface
{
    public function transform(FileResponseDto $responseDto): UploadedFile
    {
        return new UploadedFile(
            $responseDto->path,
            $responseDto->name,
            $responseDto->type,
        );
    }
}
