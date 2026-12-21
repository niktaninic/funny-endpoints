<?php
// how long until the weekend · weekend starts friday 17:00 · ?tz= like in /deploy
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-store');

$tz = $_GET['tz'] ?? 'Europe/Warsaw';
if (!in_array($tz, timezone_identifiers_list(), true)) $tz = 'Europe/Warsaw';
$z = new DateTimeZone($tz);
$now = new DateTime('now', $z);
$dow = (int)$now->format('N');

// friday 17:00 to monday 00:00 counts as weekend
$start = new DateTime('friday this week 17:00', $z);
$is = $dow >= 6 || ($dow === 5 && $now >= $start);
$left = $is ? 0 : max(0, $start->getTimestamp() - $now->getTimestamp());
$hours = intdiv($left, 3600);

if ($is)              { $s = 'weekend';    $m = "it's the weekend, why are you checking this"; }
elseif ($hours < 3)   { $s = 'almost';     $m = 'just survive a little longer'; }
elseif ($hours < 24)  { $s = 'hopeful';    $m = 'tomorrow. hold on'; }
elseif ($hours < 72)  { $s = 'suffering';  $m = 'middle of the week, the worst part'; }
else                  { $s = 'despair';    $m = 'it just started. it is so far away'; }

echo json_encode([
  'weekend'      => $is,
  'hours_left'   => $hours,
  'minutes_left' => intdiv($left % 3600, 60),
  'status'       => $s,
  'message'      => $m,
  'tz'           => $tz,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
