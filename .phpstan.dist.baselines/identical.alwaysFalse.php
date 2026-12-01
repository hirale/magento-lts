<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
    'rawMessage' => 'Strict comparison using === between int<min, -1>|int<1, 8191>|int<8193, 16383>|int<16385, max> and 8192 will always evaluate to false.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Core/functions.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Strict comparison using === between mixed and null will always evaluate to false.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Index/Model/Lock.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Strict comparison using === between non-empty-list and array{} will always evaluate to false.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Tax/Model/Resource/Setup.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Strict comparison using === between mixed and false will always evaluate to false.',
    'count' => 1,
    'path' => __DIR__ . '/../lib/Varien/Simplexml/Config.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
