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
    ],
    's1-source-about' => [
        'id' => 's1-source-about',
        'title' => 'The Archivist',
        'difficulty' => 'Simple',
        'points' => 60,
        'kind' => 'source',
        'clue' => 'One origin story holds a comment seal.',
    ],
    's1-source-contact' => [
        'id' => 's1-source-contact',
        'title' => 'Silent Channel',
        'difficulty' => 'Simple',
        'points' => 80,
        'kind' => 'source',
        'clue' => 'One public communications page carries a hidden seal.',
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
    ],
];
