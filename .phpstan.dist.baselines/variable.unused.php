<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
    'rawMessage' => 'Variable $select is never read.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Dataflow/Model/Mysql4/Catalogold.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
