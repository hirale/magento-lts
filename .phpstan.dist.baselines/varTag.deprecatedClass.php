<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Category_Collection.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Adminhtml/Block/Catalog/Category/Tree.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Product_Attribute_Collection.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Adminhtml/Model/System/Config/Clone/Media/Image.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Product_Link_Product_Collection.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Bundle/Model/Observer.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_Catalog_Model_Resource_Eav_Mysql4_Category_Tree.',
    'count' => 1,
    'path' => __DIR__ . '/../app/code/core/Mage/Catalog/Model/Category/Api.php',
];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_GiftMessage_Block_Message_Form:
after 1.3.2.4',
    'count' => 1,
    'path' => __DIR__ . '/../app/design/adminhtml/base/default/template/giftmessage/form.phtml',
];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_GiftMessage_Block_Message_Helper:
after 1.3.2.4',
    'count' => 1,
    'path' => __DIR__ . '/../app/design/adminhtml/base/default/template/giftmessage/helper.phtml',
];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_Page_Block_Js_Translate:
since 1.7.0.0 (used in adminhtml/default/default/layout/main.xml)',
    'count' => 1,
    'path' => __DIR__ . '/../app/design/adminhtml/base/default/template/page/js/translate.phtml',
];
$ignoreErrors[] = [
    'rawMessage' => 'PHPDoc tag @var references deprecated class Mage_Page_Block_Html_Toplinks:
after 1.4.0.1',
    'count' => 1,
    'path' => __DIR__ . '/../app/design/frontend/base/default/template/page/html/top.links.phtml',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
