<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
    'rawMessage' => 'Return type of method Mage_Adminhtml_Block_Urlrewrite_Category_Tree::getCategoryCollection() has typehint with deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Category_Collection.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Adminhtml/Block/Urlrewrite/Category/Tree.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Return type of method Mage_Catalog_Block_Product_Compare_Sidebar::getItems() has typehint with deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Product_Compare_Item_Collection.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Catalog/Block/Product/Compare/Sidebar.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Return type of method Mage_Catalog_Helper_Product_Compare::getItemCollection() has typehint with deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Product_Compare_Item_Collection.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Catalog/Helper/Product/Compare.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Return type of method Mage_Catalog_Model_Convert_Parser_Product::getResource() has typehint with deprecated class Mage_Catalog_Model_Mysql4_Convert:
after 1.5.0.1',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Catalog/Model/Convert/Parser/Product.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'Return type of method Mage_Customer_Model_Convert_Parser_Customer::getResource() has typehint with deprecated class Mage_Catalog_Model_Mysql4_Convert:
after 1.5.0.1',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Customer/Model/Convert/Parser/Customer.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
