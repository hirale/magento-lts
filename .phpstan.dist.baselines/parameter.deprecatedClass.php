<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
    'rawMessage' => 'Parameter $collection of method Mage_Catalog_Block_Product_Compare_Sidebar::setItems() has typehint with deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Product_Compare_Item_Collection.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Catalog/Block/Product/Compare/Sidebar.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
