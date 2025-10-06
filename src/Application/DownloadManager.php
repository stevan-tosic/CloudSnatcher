<?php

namespace CodingTask\Download\Application;

use CodingTask\Download\Application\Transformer\FileToUploadedFileTransformer;
use CodingTask\Download\Domain\Exception\UnsupportedProviderException;
use CodingTask\Download\Domain\Provider\ProviderInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class DownloadManager {
    /** @var array<string,ProviderInterface> */
    private array $providers = [];

    public function registerProvider(ProviderInterface $provider): void {
        $this->providers[get_class($provider)] = $provider;
    }

    /**
     * @throws UnsupportedProviderException
     */
    public function downloadFromUrl(string $url): UploadedFile {
        foreach ($this->providers as $provider) {
            if ($provider->supports($url)) {
                return FileToUploadedFileTransformer::transform($provider->download($url));
            }
        }

        throw new UnsupportedProviderException('No provider found for the given URL.');
    }
}
