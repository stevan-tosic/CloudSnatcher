<?php

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

$finder = Finder::create()
    ->in('./src')
    ->in('./tests');

$config = new Config('cs-fixer');
$config->setParallelConfig(ParallelConfigFactory::detect());
$config->setCacheFile('./var/cache/php-cs-fixer.cache');

return $config
    ->setFinder($finder)
    ->setRules([
        '@PSR12' => true,
        'blank_line_before_statement' => [
            'statements' => [
                'if',
                'for',
                'foreach',
                'switch',
                'return',
            ],
        ],
        'class_attributes_separation' => [
            'elements' => [
                'method' => 'one',
                'trait_import' => 'none',
            ],
        ],
        'global_namespace_import' => [
            'import_classes' => true,
            'import_constants' => null,
            'import_functions' => null,
        ],
        'no_unused_imports' => true,
        'no_extra_blank_lines' => [
            'tokens' => [
                'extra',
                'break',
                'continue',
                'curly_brace_block',
                'parenthesis_brace_block',
                'return',
                'square_brace_block',
                'throw',
                'use',
            ],
        ],
        'ordered_imports' => true,
        'phpdoc_align' => ['align' => 'vertical'],
        'phpdoc_trim' => true,
        'trailing_comma_in_multiline' => [
            'elements' => [
                'parameters',
                'arguments',
                'arrays',
            ],
        ],
        'yoda_style' => [
            'equal' => true,
            'identical' => true,
        ],
    ]);
