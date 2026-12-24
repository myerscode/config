<?php

declare(strict_types=1);

return [
    'invalid' => [
        'foo',
        'bar',
    ],
    'ref' => '${invalid}',
];
