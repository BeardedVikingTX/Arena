<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }
// Original, fixed fictional evidence. Do not add executable fixtures or live requests.
return [
    'egg-raven' => [
        'id' => 'egg-raven',
        'title' => 'Raven Signal',
        'points' => 10,
    ],
    'egg-norse' => [
        'id' => 'egg-norse',
        'title' => 'Norse Oath',
        'points' => 25,
    ],
    'egg-frost' => [
        'id' => 'egg-frost',
        'title' => 'Frost Relic',
        'points' => 50,
    ],
    'egg-grey' => [
        'id' => 'egg-grey',
        'title' => 'Grey Relay',
        'points' => 75,
    ],
    'egg-forge' => [
        'id' => 'egg-forge',
        'title' => 'Forge Secret',
        'points' => 100,
    ],
];
