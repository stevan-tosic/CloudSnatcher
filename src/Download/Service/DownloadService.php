<?php

namespace CodingTask\Download\Service;

use CodingTask\Download\Handler\Dto\FileResponseDto;
use CodingTask\Exception\DownloadException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class DownloadService implements DownloadServiceInterface
{
    public function isDownloadable(string $url): bool
    {
        $client = HttpClient::create();

        try {
            $response = $client->request(Request::METHOD_HEAD, $url, [
                'max_redirects' => 5,
                'timeout' => 5,
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode < 200 || $statusCode >= 400) {
                return false;
            }

            $headers = $response->getHeaders();
            $contentType = $headers['content-type'][0] ?? '';
            $contentLength = (int)($headers['content-length'][0] ?? 0);

            if (stripos($contentType, 'text/html') !== false) {
                return false;
            }

            if ($contentLength <= 0) {
                return false;
            }

            return true;
        } catch (
        TransportExceptionInterface |
        ClientExceptionInterface |
        RedirectionExceptionInterface |
        ServerExceptionInterface $e
        ) {
            return false;
        }
    }

    /**
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     */
    public function downloadFileFromUrl($url): FileResponseDto
    {
        $client = HttpClient::create();
        $response = $client->request(Request::METHOD_GET, $url);

        if ($response->getStatusCode() !== 200) {
            throw new DownloadException("Failed to download file: HTTP " . $response->getStatusCode());
        }

        $headers = $response->getHeaders(false);

        $disposition = $headers['content-disposition'][0] ?? null;
        $filename = 'downloaded_' . uniqid('', true);
        if ($disposition && preg_match('/filename="?([^"]+)"?/i', $disposition, $matches)) {
            $filename = $matches[1];
        } else {
            $basename = basename(parse_url($url, PHP_URL_PATH));
            if ($basename) {
                $filename = $basename;
            }
        }

        $tempDir = sys_get_temp_dir() . '/download_' . uniqid('', true);
        (new Filesystem())->mkdir($tempDir);
        $filePath = $tempDir . '/' . $filename;

        file_put_contents($filePath, $response->getContent());

        return new FileResponseDto(
            path: $filePath,
            name: $filename,
            type: $headers['content-type'][0] ?? null,
        );
    }
}