<?php

declare(strict_types=1);

return [
    'foo' => 'bar',
    'world' => 'hello',
    'nested' => [
        'foobar' => 'foo${foo}',
        'deeper' => [
            'setting' => '${world} world',
        ],
    ],
    'dotaccessor' => '${nested.deeper.setting}',
];
