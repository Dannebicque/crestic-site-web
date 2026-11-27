<?php

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector;
use Rector\Doctrine\Set\DoctrineSetList;
use Rector\Symfony\Set\SymfonySetList;

return RectorConfig::configure()
    // Paths to process
    ->withPaths([
        __DIR__ . '/src',
    ])
    // Paths to skip
    ->withSkip([
        __DIR__ . '/var',
        __DIR__ . '/vendor',
    ])
    // Path to the Symfony container XML file for Symfony integration
    ->withSymfonyContainerXml(__DIR__ . '/var/cache/dev/App_KernelDevDebugContainer.xml')
    // Auto-detect and apply rules based on composer.json
    ->withComposerBased(
        symfony: true,
        doctrine: true
    )
    // Register single rule
    ->withRules([
        TypedPropertyFromStrictConstructorRector::class,
        \Rector\Php84\Rector\Param\ExplicitNullableParamTypeRector::class,
    ])
    // prepared sets of rules to be applied
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        privatization: true,
        typeDeclarations: true,
        rectorPreset: true,
    )
    ->withPhpSets(php82: true)
    ->withSets([
        DoctrineSetList::DOCTRINE_CODE_QUALITY,
        SymfonySetList::SYMFONY_CODE_QUALITY,
    ]);
