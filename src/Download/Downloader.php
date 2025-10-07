<?php

namespace CodingTask\Download;

use CodingTask\Download\Handler\HandlerInterface;
use CodingTask\Download\Transformer\FileToUploadedFileTransformer;
use CodingTask\Download\Transformer\FileTransformerInterface;
use CodingTask\Exception\UnsupportedProviderException;
use Stringable;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class Downloader
{
    public function __construct(
        /** @var HandlerInterface[] */
        private iterable $providers,
        private FileTransformerInterface $transformer,
    ) {
        $this->providers = iterator_to_array($providers);
    }

    public function registerProvider(HandlerInterface $provider): void {
        $this->providers[get_class($provider)] = $provider;
    }

    /**
     * @throws UnsupportedProviderException
     */
    public function downloadFromUrl(string $url): Stringable
    {
        foreach ($this->providers as $provider) {
            if ($provider->supports($url)) {
                return $this->transformer->transform($provider->download($url));
            }
        }

        throw new UnsupportedProviderException('No provider found for the given URL.');
    }
}
