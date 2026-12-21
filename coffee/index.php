<?php
// rfc 2324. this is a teapot. no coffee here, ever
http_response_code(418);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-store');

$tea = ['earl grey', 'green', 'black, no sugar', 'chamomile, you need to calm down', 'whatever is left in the cupboard'];

echo json_encode([
  'status' => 418,
  'error'  => "i'm a teapot",
  'coffee' => false,
  'tea'    => $tea[array_rand($tea)],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
