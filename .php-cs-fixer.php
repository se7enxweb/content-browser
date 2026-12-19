<?php

// To support running PHP CS Fixer via PHAR file (e.g. in GitHub Actions)
require_once __DIR__ . '/vendor/netgen/layouts-coding-standard/lib/PhpCsFixer/Config.php';

return (new Netgen\Layouts\CodingStandard\PhpCsFixer\Config())
    ->addRules([
        // The 1.4 line supports PHP 7.4: no trailing commas in parameter lists
        // (PHP 8.0) and no mb_trim() and friends (PHP 8.4)
        'trailing_comma_in_multiline' => ['elements' => ['arrays', 'arguments']],
        'mb_str_functions' => false,
    ])
    ->setFinder(
        PhpCsFixer\Finder::create()
            ->exclude(['vendor', 'node_modules', 'tests/application'])
            ->in(__DIR__)
    )
;
