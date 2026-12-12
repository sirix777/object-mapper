<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php55\Rector\String_\StringClassNameToClassConstantRector;
use Rector\Set\ValueObject\LevelSetList;
use Rector\Set\ValueObject\SetList;

return static function(RectorConfig $rectorConfig): void {
    $rectorConfig->disableParallel();

    $rectorConfig->paths([
        __DIR__ . '/src',
        __DIR__ . '/test',
    ]);

    $rectorConfig->sets([
        SetList::CODE_QUALITY,
        SetList::PRIVATIZATION,
        SetList::DEAD_CODE,
        LevelSetList::UP_TO_PHP_83,
    ]);

    $rectorConfig->skip([
        // Emits fully qualified names into generated code; ::class would drop the leading backslash.
        StringClassNameToClassConstantRector::class => [__DIR__ . '/src/Generator/PhpMapperGenerator.php'],
    ]);
};
