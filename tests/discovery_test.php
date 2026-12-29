<?php
declare(strict_types=1);
/** Optional native PHP test. This key is a public fixture, never a deployment key. */
define('ARENA_ENTRY',true);
require __DIR__ . '/../public/includes/seals.php';
function check(bool $condition,string $reason): void { if(!$condition){throw new RuntimeException($reason);} }
$settings=[];
check(!hunt_ready(),'Missing key must pause the hunt');
$settings=['hunt_key'=>str_repeat('00',32),'rate_limit_key'=>str_repeat('00',32)];
check(!hunt_ready(),'Distinct key is required');
$settings['hunt_key']=implode('',array_map(fn(int $i):string=>sprintf('%02x',$i),range(0,31)));
check(hunt_ready(),'Fixture key should be valid');
$ctf=require __DIR__ . '/../public/includes/challenges.php';
$eggs=require __DIR__ . '/../public/includes/eggs.php';
$seen=[];
foreach ([false,true] as $egg) {
    foreach (($egg?$eggs:$ctf) as $id=>$def) {
        $code=discovery_code($id,$egg);
        check(is_string($code)&&preg_match('/^(ARENA|EGG)\{S1_[A-F0-9]{16}\}$/D',$code)===1,'Incorrect shape');
        check(!isset($seen[$code]),'Duplicate test code');
        $seen[$code]=true;
        if($egg) {
            $a=egg_fragment($id,1); $b=egg_fragment($id,2);
            check(is_string($a)&&is_string($b),'Missing fragment');
            check('EGG{S1_'.substr($a,-8).substr($b,-8).'}'===$code,'Fragments do not reconstruct code');
        }
    }
}
check(count($seen)===16,'Expected sixteen codes');
echo "Native discovery helper checks passed.\n";
