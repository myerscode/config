<?php

declare(strict_types=1);

use Myerscode\Config\Store;

return [
    'dir' => [
        'commands' => '${base}/Commands',
        'events' => '${base}/Events',
        'listeners' => '${base}/Listeners',
    ],
    'store' => Store::class,
];
