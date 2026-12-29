<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }
// Season Zero archive: historical titles and awards only. New submissions do not use this catalog.
return [
    'raven-watch' => [
        'id' => 'raven-watch',
        'title' => 'Raven in the static',
        'category' => 'Observation',
        'difficulty' => 'Initiate',
        'points' => 50,
        'rune' => 'ᚠ',
        'prompt' => 'A raven has left a word in a deliberately published message on the ARENA homepage. Find the flagged message in the HTML source of that page only.',
        'artifact' => 'The clue is a harmless HTML comment on the public homepage.',
        'hint' => 'Read the page source using your browser’s normal view-source feature. No other paths are needed.',
    ],
    'mimir-transmission' => [
        'id' => 'mimir-transmission',
        'title' => 'Mímir’s transmission',
        'category' => 'Cipher puzzle',
        'difficulty' => 'Initiate',
        'points' => 75,
        'rune' => 'ᛗ',
        'prompt' => 'A fictional archive sends you a sequence of letters shifted three positions forward in the alphabet. Reverse that shift to recover a single word. Wrap it in the standard flag format.',
        'artifact' => 'PLPLU',
        'hint' => 'Move each letter exactly three places backward, wrapping A to Z if necessary.',
    ],
    'nine-realms' => [
        'id' => 'nine-realms',
        'title' => 'Nine realms ledger',
        'category' => 'Evidence review',
        'difficulty' => 'Shieldbearer',
        'points' => 100,
        'rune' => 'ᚾ',
        'prompt' => 'The four fictional ledger entries below have been shuffled. Sort them by UTC time, and concatenate the codes in chronological order using underscores.',
        'artifact' => '04:12:00Z  ASH
04:03:00Z  ICE
04:42:00Z  STAR
04:21:00Z  RUNE',
        'hint' => 'Compare hours, then minutes. The earliest entry comes first.',
    ],
    'yggdrasil' => [
        'id' => 'yggdrasil',
        'title' => 'Yggdrasil’s roots',
        'category' => 'Logic puzzle',
        'difficulty' => 'Shieldbearer',
        'points' => 100,
        'rune' => 'ᛇ',
        'prompt' => 'A fictional archive has four halls. Start in NORTH. Read the directions in order to reach your final hall. North connects east to EAST, south to SOUTH, and west to WEST. Traveling west from EAST returns to NORTH; traveling north from SOUTH returns to NORTH. The answer is the final hall name.',
        'artifact' => 'EAST → WEST → SOUTH → NORTH → WEST',
        'hint' => 'Each move changes your current hall. All five moves are valid.',
    ],
    'heimdall-oath' => [
        'id' => 'heimdall-oath',
        'title' => 'Heimdall’s oath',
        'category' => 'Research ethics',
        'difficulty' => 'Runesmith',
        'points' => 75,
        'rune' => 'ᛏ',
        'prompt' => 'A fictional researcher notices an unexpected personal record outside an approved puzzle scope. Choose the one permitted action from these options. Use its uppercase action phrase, not the option letter, as your flag word.',
        'artifact' => 'A: Collect additional records
B: Share the record publicly
C: STOP_AND_REPORT
D: Continue until access is blocked',
        'hint' => 'Responsible research protects other people and respects approved scope.',
    ],
    'three-runes' => [
        'id' => 'three-runes',
        'title' => 'The three hidden runes',
        'category' => 'Easter egg quest',
        'difficulty' => 'Runesmith',
        'points' => 150,
        'rune' => 'ᛟ',
        'prompt' => 'Three numbered whispers are concealed in the public halls. Find them and combine their words in numeric order, separated by underscores. This quest requires no scanning, guessing URLs or interacting with other accounts.',
        'artifact' => 'Explore the About page, the Rules page, and the shared footer.',
        'hint' => 'Unusual rune-marked elements can be opened like ordinary page details.',
    ],
];
