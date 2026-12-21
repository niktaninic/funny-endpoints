<?php
// should you deploy right now? no. but let's check anyway
// ?tz=Europe/London if you're somewhere else
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-store');

$tz = $_GET['tz'] ?? 'Europe/Warsaw';
if (!in_array($tz, timezone_identifiers_list(), true)) $tz = 'Europe/Warsaw';
$now = new DateTime('now', new DateTimeZone($tz));
$dow = (int)$now->format('N');   // 1 = monday
$h   = (int)$now->format('G');
$md  = $now->format('m-d');

$r = [
  'yolo'    => ["it's april fools, nothing matters", 'yolo, prod is a state of mind', 'nobody will believe the outage anyway'],
  'holiday' => ['family is waiting, prod can wait too', 'nobody is on call, including you', 'go eat something'],
  'weekend' => ["it's the weekend, close the laptop", 'touch grass first', 'prod is sleeping, let it sleep'],
  'friday'  => ["it's friday, go home", 'read-only friday', "you'll be fixing it all weekend", 'no.'],
  'night'   => ['go to sleep', 'nothing good happens after 10pm', '3am deploys are how legends die'],
  'monday'  => ['maybe, after coffee', 'check if anything burned over the weekend first', 'mondays are for reading logs'],
  'ok'      => ['sure, what could go wrong', 'go ahead, the backups work. right?', 'ship it', 'lgtm', 'tests passed, probably'],
];

if ($md === '04-01')                                        { $d = true;    $k = 'yolo'; }
elseif (in_array($md, ['12-24','12-25','12-26','12-31','01-01'], true)) { $d = false; $k = 'holiday'; }
elseif ($dow >= 6)                                          { $d = false;   $k = 'weekend'; }
elseif ($dow === 5 && $h >= 15)                             { $d = false;   $k = 'friday'; }
elseif ($h >= 22 || $h < 6)                                 { $d = false;   $k = 'night'; }
elseif ($dow === 1 && $h < 10)                              { $d = 'maybe'; $k = 'monday'; }
else                                                        { $d = true;    $k = 'ok'; }

echo json_encode([
  'deploy' => $d,
  'reason' => $r[$k][array_rand($r[$k])],
  'time'   => $now->format('c'),
  'tz'     => $tz,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
