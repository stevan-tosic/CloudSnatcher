<?php


namespace CodingTask\Download\Application\Transformer;

use CodingTask\Download\Domain\Dto\FileResponseDto;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class FileToUploadedFileTransformer
{
    public static function transform(FileResponseDto $file): UploadedFile
    {
        return new UploadedFile(
            $file->path,
            $file->name,
            $file->type,
        );
    }
}
