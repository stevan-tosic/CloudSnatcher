# File Download Manager

[Task description](Evermed--Coding-Task--Download-Library.pdf) 

[Architecture of the project](./docs/architecture.md)  
[Download-manager-design](./docs/download-manager-design.md)  
[Extensibility-plan](./docs/extensibility-plan.md)

Usage example 
```php
<?php

require_once '/path/to/bootstrap_container.php';

$container = build_container();

// Get the Downloader service
/** @var \CodingTask\Download\Downloader $downloader */
$downloader = $container->get(\CodingTask\Download\Downloader::class);

// Use the downloader
$file = $downloader->download('https://example.com/file.pdf');
```

```php
<?php

use CodingTask\Download\Downloader;
use Symfony\Component\HttpFoundation\File\UploadedFile;

// Get the Downloader service from the container
$downloader = $container->get(Downloader::class);

// Download the file from Google Drive
$file = $downloader->download('https://drive.google.com/file/d/1CNxI7yZ8d8vw0lGy3ghb21W0ZljE2SD1/view?usp=sharing');

/** @var UploadedFile $file */
echo $file->getClientOriginalName(); // fake CV.pdf
echo $file->getMimeType();           // application/pdf
```