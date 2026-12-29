<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }
// Original, fixed fictional evidence. Do not add executable fixtures or live requests.
return [
    's1-source-index' => [
        'id' => 's1-source-index',
        'title' => 'The Front Gate',
        'difficulty' => 'Simple',
        'points' => 40,
        'kind' => 'source',
        'clue' => 'One public landing page carries a source-only seal.',
        'answer_hash' => '51f60acb648b755af75268593e0b9a4eb873a35da7b13eaf33a31b6e98c29174',
    ],
    's1-source-about' => [
        'id' => 's1-source-about',
        'title' => 'The Archivist',
        'difficulty' => 'Simple',
        'points' => 60,
        'kind' => 'source',
        'clue' => 'One origin story holds a comment seal.',
        'answer_hash' => 'ce741747770514a38b0e13adc499d777631ea16549d6ffd4333e693520c60f11',
    ],
    's1-source-contact' => [
        'id' => 's1-source-contact',
        'title' => 'Silent Channel',
        'difficulty' => 'Simple',
        'points' => 80,
        'kind' => 'source',
        'clue' => 'One public communications page carries a hidden seal.',
        'answer_hash' => 'c0c12633c02da10999eb197fa4de1f9fa068e27b9ef810b3f8872155b919504c',
    ],
    's1-render-url' => [
        'id' => 's1-render-url',
        'title' => 'Echo Chamber',
        'difficulty' => 'Medium',
        'points' => 125,
        'kind' => 'case',
        'category' => 'XSS · fictional URL-output review',
        'prompt' => 'Review these three authored renderer audit snapshots. Which one indicates a potential output-encoding defect?',
        'artifact' => 'R1: Parameter text displayed as literal text.
R2: User-supplied text interpreted as markup in the rendered document.
R3: Parameter discarded by the application.',
        'options' => ['R1 — literal text', 'R2 — interpreted markup', 'R3 — discarded text'],
        'correct' => 1,
        'hint' => 'Render untrusted data as text in the appropriate context.',
        'flag' => 'ARENA{ECHO_BOUNDARY_691}',
        'answer_hash' => '61d2b76dcf03adca7c45e3cc40c656a21510fe7a5b3c78c64a5083b4a9ca311c',
    ],
    's1-render-form' => [
        'id' => 's1-render-form',
        'title' => 'The Ink Gate',
        'difficulty' => 'Medium',
        'points' => 150,
        'kind' => 'case',
        'category' => 'XSS · fictional form-output review',
        'prompt' => 'A fictional comment service has three reviewer observations. Select the one that warrants an unsafe-output finding.',
        'artifact' => 'A: Content was accepted and displayed as text.
B: The UI encodes data before displaying it.
C: A reviewer reports that stored user content was interpreted as document markup.',
        'options' => ['A — displayed as text', 'B — encoded output', 'C — markup interpretation'],
        'correct' => 2,
        'hint' => 'Validate input for the business need and use appropriate output handling.',
        'flag' => 'ARENA{INK_GATE_472}',
        'answer_hash' => 'efa496b71a5d406ac85af3278e0ceda0d65fe59e877c9cb1810eee92680a902f',
    ],
    's1-query-ledger' => [
        'id' => 's1-query-ledger',
        'title' => 'Broken Ledger',
        'difficulty' => 'Medium',
        'points' => 175,
        'kind' => 'case',
        'category' => 'SQL injection · recorded evidence review',
        'prompt' => 'Three prewritten audit findings describe a fictional data layer. Identify the finding that suggests data and instructions were not separated.',
        'artifact' => 'Q1: Fixed query structure; values bound separately.
Q2: User data changed the meaning of a database instruction in an offline audit.
Q3: Invalid numeric field rejected before storage.',
        'options' => ['Q1 — fixed structure', 'Q2 — meaning changed', 'Q3 — rejected value'],
        'correct' => 1,
        'hint' => 'Use parameterized queries and validate values against business constraints.',
        'flag' => 'ARENA{LEDGER_CROSSING_315}',
        'answer_hash' => '5610d57fd3ff96c11f882e309305e88363faba446b30ab69134896d0bc83b02f',
    ],
    's1-query-vault' => [
        'id' => 's1-query-vault',
        'title' => 'Vault of Records',
        'difficulty' => 'Medium',
        'points' => 200,
        'kind' => 'case',
        'category' => 'SQL injection · recorded triage',
        'prompt' => 'The fictional review team must identify the strongest evidence of an instruction/data separation flaw. No requests or database statements are provided.',
        'artifact' => 'A: One generic server error with no other evidence.
B: Screenshot of a database technology badge.
C: Reviewed test record explicitly establishes that data altered instruction structure.',
        'options' => ['A — error alone', 'B — technology badge', 'C — reviewed evidence'],
        'correct' => 2,
        'hint' => 'A generic error is not sufficient to establish an injection finding.',
        'flag' => 'ARENA{VAULT_BOUNDARY_864}',
        'answer_hash' => '7d41868efff7063d38f7060a56a2294c431e3ea89c0a8ed6530d65ea1233cff1',
    ],
    's1-access-player' => [
        'id' => 's1-access-player',
        'title' => 'The Borrowed Sigil',
        'difficulty' => 'Hard',
        'points' => 250,
        'kind' => 'case',
        'category' => 'IDOR · synthetic player record',
        'prompt' => 'An auditor has three fictional access decisions. Which decision conflicts with the stated policy? Only the owner may view a private profile.',
        'artifact' => 'A: Player ALPHA opens own private profile; allowed.
B: Player BETA opens own private profile; allowed.
C: Player GAMMA is granted another player’s private profile in the fictional trace.',
        'options' => ['A — own profile', 'B — own profile', 'C — another private profile'],
        'correct' => 2,
        'hint' => 'Check authorization relative to the authenticated identity and the object on every access.',
        'flag' => 'ARENA{SIGIL_OWNERSHIP_207}',
        'answer_hash' => 'e9710509ebb18c5f3757c538ae91ba4ea281c7ca8055815e28b59bc93aa9d5a5',
    ],
    's1-access-article' => [
        'id' => 's1-access-article',
        'title' => 'The Sealed Manuscript',
        'difficulty' => 'Hard',
        'points' => 275,
        'kind' => 'case',
        'category' => 'IDOR · synthetic editorial record',
        'prompt' => 'A fictional publishing system permits public articles to be read by anyone and unpublished drafts by their assigned editor only. Which recorded decision violates the rule?',
        'artifact' => 'A: Reader views a published article; allowed.
B: Reader is granted a draft belonging to an unrelated editor; allowed.
C: Assigned editor views own draft; allowed.',
        'options' => ['A — published article', 'B — unrelated draft', 'C — assigned editor'],
        'correct' => 1,
        'hint' => 'Apply state and object-level authorization before returning content.',
        'flag' => 'ARENA{SEALED_MANUSCRIPT_943}',
        'answer_hash' => '32459d6df6176d27f3a762b249386028e76afec0d711a9e0563bb8aa78e6a8e0',
    ],
    's1-access-product' => [
        'id' => 's1-access-product',
        'title' => 'The Quartermaster',
        'difficulty' => 'Hard',
        'points' => 300,
        'kind' => 'case',
        'category' => 'IDOR · synthetic inventory record',
        'prompt' => 'Public product descriptions are open; supplier-only cost sheets belong to the assigned vendor. Select the fictional decision that violates access policy.',
        'artifact' => 'A: Vendor A views Vendor B’s restricted cost sheet and is granted access.
B: Shopper views a public product description.
C: Vendor B accesses their assigned cost sheet.',
        'options' => ['A — unrelated vendor cost sheet', 'B — public description', 'C — assigned cost sheet'],
        'correct' => 0,
        'hint' => 'Restrict private inventory information by role and object ownership, not just authentication.',
        'flag' => 'ARENA{QUARTERMASTER_528}',
        'answer_hash' => 'bca0de6b83641765c978aa257a7741e1638539ecfe9d4c85b4ed676d45e26d68',
    ],
    's1-media-review' => [
        'id' => 's1-media-review',
        'title' => 'The Black Forge',
        'difficulty' => 'Extreme',
        'points' => 500,
        'kind' => 'case',
        'category' => 'RCE risk · fictional media security review',
        'prompt' => 'The following is a prewritten review of three fictional upload pipelines. Identify the design that creates an execution-risk boundary failure. No files are executed, inspected for payloads, or uploaded as part of the case.',
        'artifact' => 'A: Raster image is size-limited, decoded, re-encoded and served as data.
B: The original user-provided file is accepted into a boundary where user content may be treated as a program.
C: Unsupported file type is rejected before processing.',
        'options' => ['A — re-encoded image', 'B — execution boundary failure', 'C — rejected type'],
        'correct' => 1,
        'hint' => 'Keep untrusted files out of executable locations and use a constrained media pipeline.',
        'flag' => 'ARENA{BLACK_FORGE_817}',
        'answer_hash' => 'c4eec717f51381c8f16773d2d108f84af89192dd1b0fbf27d0291d7364148bc4',
    ],
];
