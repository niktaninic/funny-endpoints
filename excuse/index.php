<?php
// random sysadmin excuse · ?id=7 for a specific one · ?today for the excuse of the day
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-store');

$e = [
  "it's dns. it's always dns",
  'works on my machine',
  'works on my proxmox',
  'the cache was stale',
  'cosmic rays flipped a bit',
  'the intern did it (we have no intern)',
  'someone unplugged the wrong cable',
  'the cat walked on the keyboard',
  'the certificate expired at midnight',
  'it was a feature, not a bug',
  'the backup was running',
  'the disk was 100% full of logs',
  'ntp drifted and everything got confused',
  'the firewall said no',
  'upstream changed something',
  'the cloud is just someone else\'s computer and they rebooted it',
  'a kernel update needed a reboot',
  'the ups beeped and i panicked',
  'mercury is in retrograde',
  'a yaml indentation issue',
  'we were rate limited by ourselves',
  'the docker image was latest',
  'someone ran apt full-upgrade on friday',
  'the router decided to have a moment',
  'the dhcp lease ran out',
  'ipv6 did something weird',
  'the cron job ran twice',
  'the cron job never ran',
  'timezones',
  'daylight saving time',
  'a leap second',
  'the database was locked',
  'too many open files',
  'oom killer chose violence',
  'the swap was full',
  'it was fine in staging',
  'there is no staging',
  'someone force pushed',
  'merge conflict resolved wrong',
  'the regex was greedy',
  'unicode',
  'an off by one error',
  'a race condition, sometimes',
  'the logs were rotated before i could read them',
  'monitoring was down too so technically nothing happened',
  'the alert went to an email nobody reads',
  'the power went out',
  'the isp is doing maintenance',
  'bgp',
  'solar flares',
  'it fixed itself after a reboot so we will never know',
  'i was asleep',
  'the documentation said so',
  'there was no documentation',
  'a dependency of a dependency got updated',
  'node_modules became sentient',
  'the build cache lied',
  'the vm ran out of entropy',
  'the hamster powering the server got tired',
  'it was a planned outage, we just didn\'t plan it',
];

if (isset($_GET['id']) && ctype_digit((string)$_GET['id']) && (int)$_GET['id'] < count($e)) $i = (int)$_GET['id'];
elseif (isset($_GET['today'])) { $i = hexdec(substr(hash('sha256', 'excuse:' . gmdate('Y-m-d')), 0, 8)) % count($e); }
else $i = array_rand($e);

echo json_encode(['id' => $i, 'excuse' => $e[$i]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
