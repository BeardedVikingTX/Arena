<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }
return [
    's1-render-url' => [
        ['question'=>'How should the analyst describe the reviewed output observation?','options'=>['A documented boundary concern; its scope and impact still need evidence','A confirmed compromise of every account','A valid report solely because a parameter exists'],'correct'=>0]
    ],
    's1-render-form' => [
        ['question'=>'Which statement properly distinguishes the observation from impact?','options'=>['All stored input is inherently dangerous','The fictional output handling is concerning, but there is no evidence here of a real user compromise','The application must be safe because the form accepted text'],'correct'=>1]
    ],
    's1-query-ledger' => [
        ['question'=>'Which finding statement is appropriately bounded by the supplied evidence?','options'=>['A real production database was completely disclosed','Any database error means compromise','The fictional review indicates a failure to separate instructions and data; impact remains unverified'],'correct'=>2]
    ],
    's1-query-vault' => [
        ['question'=>'Which report should be escalated for a separate authorized review?','options'=>['The record documenting changed instruction semantics, with its evidence limitations','The screenshot alone','Every generic error without context'],'correct'=>0]
    ],

    's1-access-player' => [
        ['question'=>'Which policy check would make the private-profile decision safe?','options'=>['Trust the visible profile link','Verify the authenticated identity owns the requested private record','Require only a successful sign-in'],'correct'=>1]
    ],
    's1-access-article' => [
        ['question'=>'Which policy must apply to unpublished content?','options'=>['Allow every signed-in reader','Allow access to drafts whenever the title is known','Require the assigned editor or an explicitly authorized editorial role'],'correct'=>2]
    ],
    's1-access-product' => [
        ['question'=>'Which control is missing in the fictional cost-sheet decision?','options'=>['Object ownership and appropriate vendor authorization','An extra public catalog label','A larger inventory count'],'correct'=>0]
    ],
    's1-media-review' => [
        ['question'=>'What does the recorded risky design establish by itself?','options'=>['A confirmed command execution incident','An exposure to execution risk that needs a separate authorized evaluation','A confirmed compromise of every player'],'correct'=>1],
        ['question'=>'Which preventive design targets the documented boundary?','options'=>['Keep original uploaded bytes in a program-processing path','Rely on the user-provided filename','Constrain accepted raster formats, re-encode media and store only generated non-executable output'],'correct'=>2],
        ['question'=>'What should a reviewer retain for this exercise?','options'=>['The supplied fictional review record and its limitations','Real player files from unrelated accounts','An executable file embedded in a profile photo'],'correct'=>0]
    ],
];
