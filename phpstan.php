<?php declare(strict_types=1);

use SanderMuller\PhpstanPreset\Preset;

return Preset::package()
    ->withPaths([
        'src',
        'tests',
    ])
    ->withParameters([
        'type_perfect' => [
            'narrow_param' => false,
            'narrow_return' => false,
            'null_over_false' => false,
        ],
    ])
    ->withIgnoredError(identifier: 'property.notFound', paths: ['tests/*'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'method.nonObject', paths: ['tests/*'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'property.nonObject', paths: ['tests/*'], reportUnmatched: false)
    ->build();
