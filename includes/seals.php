<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }

/**
 * Discovery codes are deployment-specific. The private hunt key never appears in
 * the client or source repository. Public clues reveal only intended game data.
 * This does not change existing player/challenge identifiers or recorded awards.
 */
function hunt_ready(): bool
{
    global $settings;
    $key=$settings['hunt_key'] ?? null;
    return is_string($key) && preg_match('/^[a-f0-9]{64}$/Di',$key) === 1
        && strtolower($key) !== strtolower((string)($settings['rate_limit_key'] ?? ''));
}

function discovery_code(string $id, bool $egg): ?string
{
    global $settings;
    if (!hunt_ready()) { return null; }
    // Known catalog IDs only: callers select an existing authored discovery, never an arbitrary target.
    $prefix=$egg?'EGG':'ARENA';
    $material='ARENA|season-one|'.($egg?'egg':'ctf').'|'.$id;
    $token=strtoupper(substr(hash_hmac('sha256',$material,hex2bin($settings['hunt_key'])),0,16));
    return $prefix.'{S1_'.$token.'}';
}

/** Output a deliberately published source-reading clue, not a real secret or error. */
function source_seal(string $id): void
{
    $code=discovery_code($id,false);
    if ($code!==null) { echo '<!-- Archive seal: '.e($code)." -->\n"; }
}

/** Each egg is two fragments, linked by a matching sigil and ordered I/II. */
function egg_fragment(string $id, int $part): ?string
{
    $marks=['egg-raven'=>'ᚱ RAVEN','egg-norse'=>'ᛏ OATH','egg-frost'=>'ᚺ FROST','egg-grey'=>'ᛗ RELAY','egg-forge'=>'ᛟ FORGE'];
    if (!isset($marks[$id]) || !in_array($part,[1,2],true)) { return null; }
    $code=discovery_code($id,true);
    if ($code===null) { return null; }
    // EGG{S1_ + sixteen hex characters + }, split into two eight-character fragments.
    $hex=substr($code,7,16);
    return $marks[$id].' · '.($part===1?'I':'II').' · '.substr($hex,($part-1)*8,8);
}

function egg_fragment_comment(string $id,int $part): void
{
    $piece=egg_fragment($id,$part);
    if ($piece!==null) { echo '<!-- '.e($piece)." -->\n"; }
}

function egg_fragment_mark(string $id,int $part,string $label): void
{
    $piece=egg_fragment($id,$part);
    if ($piece===null) { return; }
    // Small but accessible: an ordinary details element, keyboard/touch usable.
    echo '<details class="relic-mark"><summary>'.e($label).'</summary><p class="mono">'.e($piece).'</p></details>';
}
