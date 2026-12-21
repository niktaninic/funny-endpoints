<?php
// baguette of the day · same all day · ?date=2027-04-01 for another day
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=300');

date_default_timezone_set('Europe/Warsaw');
$day = date('Y-m-d');
if (isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'])) $day = $_GET['date'];

// hash of the date picks everything, so it's stable
$h = hash('sha256', 'baguette:' . $day);
$n = fn($i, $max) => hexdec(substr($h, $i * 4, 4)) % $max;

$crust = ['crispy', 'very crispy', 'dangerously crispy', 'soft (suspicious)', 'burnt but proud', 'golden'];
$mood  = ['smug', 'sleepy', 'chaotic', 'confident', 'stale inside', 'ready for war', 'french'];
$fresh = ['fresh out of the oven', 'this morning', 'yesterday', 'unknown', 'do not ask'];

echo json_encode([
  'date'      => $day,
  'length_cm' => 50 + $n(0, 31),
  'crust'     => $crust[$n(1, count($crust))],
  'mood'      => $mood[$n(2, count($mood))],
  'baked'     => $fresh[$n(3, count($fresh))],
  'weapon'    => $n(4, 4) === 0,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
