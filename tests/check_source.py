#!/usr/bin/env python3
"""Offline integrity checks. No network requests or actual vulnerability tests."""
from pathlib import Path
import hashlib, re, subprocess, shutil, sqlite3
import xml.etree.ElementTree as ET
ROOT=Path(__file__).resolve().parents[1]
PUB=ROOT/'public'
routes=['index','about','contact','terms','privacy','easter_eggs','challenges','register','login','dashboard','profile','leaderboard','submit_flag','submit_egg','logout','avatar','articles','products','case']
for name in routes:
    s=(PUB/(name+'.php')).read_text()
    assert 'includes/bootstrap.php' in s, name
    if name not in {'submit_flag','submit_egg','logout','avatar'}:
        assert 'page_start(' in s and 'page_end();' in s, name
for f in PUB.rglob('*.php'):
    s=f.read_text()
    for href in re.findall(r'(?:href|src|action)="([^"]+)"',s):
        if '<?' in href or href.startswith(('#','http','mailto:','data:')):
            continue
        if href.endswith('.php') or href.startswith('assets/') or '.php?' in href:
            assert (PUB/href.split('?',1)[0]).is_file(),(f,href)
catalog=(PUB/'includes/challenges.php').read_text()
eggs=(PUB/'includes/eggs.php').read_text()
pattern=r"'id' => '([^']+)',.*?'points' => (\d+),.*?'answer_hash' => '([a-f0-9]{64})'"
ctf_rows=re.findall(pattern,catalog,re.S)
egg_rows=re.findall(pattern,eggs,re.S)
assert len(ctf_rows)==11 and sum(int(x[1]) for x in ctf_rows)==2155
assert len(egg_rows)==5 and sum(int(x[1]) for x in egg_rows)==260
assert len({x[0] for x in ctf_rows+egg_rows})==16
# Every hash corresponds to one intentional fictional code in the authored public or fixed case content.
raw='\n'.join(f.read_text() for f in PUB.rglob('*.php') if f.name!='legacy_challenges.php')
flags=set(re.findall(r'(?:ARENA|EGG)\{[A-Z0-9_]+\}',raw))
digests={hashlib.sha256(v.encode()).hexdigest() for v in flags}
for slug,points,digest in ctf_rows+egg_rows: assert digest in digests,slug
# Case doors link only to defined fixed case records and each new case has a door.
door_ids=set(re.findall(r"case_door\('([^']+)'",raw))
case_ids={
    part.split("'id' => '",1)[1].split("'",1)[0] for part in catalog.split("    ],") if "'kind' => 'case'" in part}
assert door_ids==case_ids and len(case_ids)==8,(door_ids,case_ids)
assert "password_needs_rehash($user['password_hash']" in (PUB/'login.php').read_text()
assert "password_needs_rehash($hash" not in (PUB/'login.php').read_text()
schema=(ROOT/'database/upgrade_0.3.sql').read_text()
assert schema.count('CREATE TABLE IF NOT EXISTS')==5
assert 'PRIMARY KEY (user_id, egg_id)' in schema
assert 'INSERT IGNORE INTO arena_articles' in schema and 'INSERT IGNORE INTO arena_products' in schema
for path in re.findall(r"'(assets/img/[^']+\.webp)'",schema):
    f=PUB/path
    assert f.is_file() and f.read_bytes()[8:12]==b'WEBP',path
assert len(re.findall(r"'assets/img/[^']+\.webp'",schema))==6
# Independent fixture test of the exact leaderboard SELECT in SQLite: aggregates both
# ledgers without double counting, retains legacy XP, and orders scores deterministically.
sql=re.search(r'\$rows=db\(\)->query\("([\s\S]+?)"\)->fetchAll', (PUB/'leaderboard.php').read_text()).group(1)
db=sqlite3.connect(':memory:')
db.executescript('CREATE TABLE arena_users(id INT,handle TEXT);CREATE TABLE arena_solves(user_id INT,challenge_id TEXT,awarded_points INT,PRIMARY KEY(user_id,challenge_id));CREATE TABLE arena_egg_claims(user_id INT,egg_id TEXT,awarded_points INT,PRIMARY KEY(user_id,egg_id));')
db.executemany('INSERT INTO arena_users VALUES (?,?)',[(1,'raven'),(2,'shield'),(3,'empty')])
db.executemany('INSERT INTO arena_solves VALUES (?,?,?)',[(1,'old',50),(1,'new',100),(2,'new',200)])
db.executemany('INSERT INTO arena_egg_claims VALUES (?,?,?)',[(1,'a',25),(1,'b',50)])
assert db.execute(sql).fetchall()==[('raven',225,2,2),('shield',200,1,0)]
try:
    db.execute('INSERT INTO arena_egg_claims VALUES (1,"a",100)')
    raise AssertionError('Duplicate fixture award was accepted')
except sqlite3.IntegrityError: pass
avatar=(PUB/'includes/avatar_handler.php').read_text()
assert 'is_uploaded_file' in avatar and 'imagejpeg' in avatar and '2048' in avatar
assert 'move_uploaded_file' not in avatar
assert "WHERE user_id = ?" in (PUB/'avatar.php').read_text()
assert not (ROOT/'arena-private/settings.php').exists() and not list(PUB.rglob('*.sql'))
ET.parse(PUB/'sitemap.xml')
if shutil.which('node'): subprocess.run(['node','--check',str(PUB/'assets/js/functions.js')],check=True)
if shutil.which('php'):
    for f in list(PUB.rglob('*.php'))+[ROOT/'arena-private/settings.example.php']:
        subprocess.run(['php','-l',str(f)],check=True)
else: print('PHP lint unavailable in this workspace.')
print('PASS: routes, 16 unique discoveries, flag digests, 8 hidden dossier doors, 2,415 XP, 6 WebP assets, additive schema, fixture leaderboard, duplicate constraint, upload controls, login fix, JavaScript and sitemap.')
