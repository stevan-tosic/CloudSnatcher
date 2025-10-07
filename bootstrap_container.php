<?php

use CodingTask\Download\Downloader;
use CodingTask\Download\Handler\GoogleDriveProvider;
use CodingTask\Download\Handler\HttpUrlProvider;
use CodingTask\Download\Handler\OneDriveProvider;
use CodingTask\Download\Service\DownloadService;
use CodingTask\Download\Service\DownloadServiceInterface;
use CodingTask\Download\Transformer\FileToUploadedFileTransformer;
use CodingTask\Download\Transformer\FileTransformerInterface;
use Symfony\Component\DependencyInjection\Argument\TaggedIteratorArgument;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

function build_container(): ContainerBuilder
{
    $c = new ContainerBuilder();

    $c->setParameter('container.dumper.inline_class_loader', true);

    $c->register(DownloadService::class)
        ->setAutowired(true)
        ->setAutoconfigured(true);

    $c->register(FileToUploadedFileTransformer::class)
        ->setAutowired(true)
        ->setAutoconfigured(true);

    $c->setAlias(
        FileTransformerInterface::class,
        FileToUploadedFileTransformer::class,
    );

    $c->setAlias(
        DownloadServiceInterface::class,
        DownloadService::class,
    );

    $c->register(FileToUploadedFileTransformer::class)
        ->setAutowired(true)
        ->setAutoconfigured(true);

    $c->register(GoogleDriveProvider::class)
        ->setAutowired(true)
        ->setAutoconfigured(true)
        ->addTag('coding_task.downloader.provider');

    $c->register(OneDriveProvider::class)
        ->setAutowired(true)
        ->setAutoconfigured(true)
        ->addTag('coding_task.downloader.provider');

    $c->register(HttpUrlProvider::class)
        ->setAutowired(true)
        ->setAutoconfigured(true)
        ->addTag('coding_task.downloader.provider');

    $c->register(Downloader::class)
        ->setAutowired(true)
        ->setPublic(true)
        ->setAutoconfigured(true)
        ->addArgument(new TaggedIteratorArgument('coding_task.downloader.provider'))
        ->addArgument(new Reference(FileToUploadedFileTransformer::class));

    $c->compile();

    return $c;
}
