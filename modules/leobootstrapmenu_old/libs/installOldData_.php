<?php
/**
 * 2007-2015 Apollotheme
 *
 * NOTICE OF LICENSE
 *
 * ApPageBuilder is module help you can build content for your shop
 *
 * DISCLAIMER
 *
 *  @author    Apollotheme <apollotheme@gmail.com>
 *  @copyright 2007-2019 Apollotheme
 *  @license   http://apollotheme.com - prestashop template provider
 */

// validate Ps9 beta no meta_keywords column
if(version_compare(Configuration::get('PS_VERSION_DB'), '9.0.0', '>='))
{
    if (Db::getInstance()->executeS('SHOW TABLES LIKE \'%product_lang%\'') && count(Db::getInstance()->executes('SELECT "meta_keywords" FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = "'._DB_NAME_.'" AND TABLE_NAME = "'._DB_PREFIX_.'product_lang" AND COLUMN_NAME = "meta_keywords"'))<1) {
        DB::getInstance()->execute('ALTER TABLE `'._DB_PREFIX_.'product_lang` ADD `meta_keywords` varchar(255) DEFAULT NULL');
    }
    if (Db::getInstance()->executeS('SHOW TABLES LIKE \'%category_lang%\'') && count(Db::getInstance()->executes('SELECT "meta_keywords" FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = "'._DB_NAME_.'" AND TABLE_NAME = "'._DB_PREFIX_.'category_lang" AND COLUMN_NAME = "meta_keywords"'))<1) {
        DB::getInstance()->execute('ALTER TABLE `'._DB_PREFIX_.'category_lang` ADD `meta_keywords` varchar(255) DEFAULT NULL');
    }
}