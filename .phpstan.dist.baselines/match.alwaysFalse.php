<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
    'rawMessage' => 'Match arm comparison between 3|int<min, -1>|int<5, 7>|int<9, 15>|int<17, 31>|int<33, 63>|int<65, 127>|int<129, 255>|int<257, 511>|int<513, 1023>|int<1025, 2047>|int<2049, 4095>|int<4097, 8191>|int<8193, 16383>|int<16385, max> and 16384 is always false.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Core/functions.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Match arm comparison between 3|int<min, -1>|int<5, 7>|int<9, 15>|int<17, 31>|int<33, 63>|int<65, 127>|int<129, 255>|int<257, 511>|int<513, 1023>|int<1025, 2047>|int<2049, 4095>|int<4097, 8191>|int<8193, 16383>|int<16385, max> and 8192 is always false.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Core/functions.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
