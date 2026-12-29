<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }
// Original, fixed fictional evidence. Do not add executable fixtures or live requests.
return [
    'egg-raven' => [
        'id' => 'egg-raven',
        'title' => 'Raven Signal',
        'points' => 10,
        'answer_hash' => '48026d6d467d9bc27951a239c59f7b859437387fe7ff900114547624ffc06299',
    ],
    'egg-norse' => [
        'id' => 'egg-norse',
        'title' => 'Norse Oath',
        'points' => 25,
        'answer_hash' => '0e97fcf4fade7b31fbc68878e1cbb84db031e75114a93e2e4ebbfafe7f8fdb1a',
    ],
    'egg-frost' => [
        'id' => 'egg-frost',
        'title' => 'Frost Relic',
        'points' => 50,
        'answer_hash' => '7d00f9c7425c02ddd01ec068d2aa46068966b22587ae13fe17b5510b89753ce2',
    ],
    'egg-grey' => [
        'id' => 'egg-grey',
        'title' => 'Grey Relay',
        'points' => 75,
        'answer_hash' => 'cdb9d03e30628e495791dc19c3ba0a6f155e376dd022738251c5db56de1fa2c1',
    ],
    'egg-forge' => [
        'id' => 'egg-forge',
        'title' => 'Forge Secret',
        'points' => 100,
        'answer_hash' => '30b6b7828962e7cac54a5403afb651c5d927d94f213f3343912402dc9b8c3c5b',
    ],
];
