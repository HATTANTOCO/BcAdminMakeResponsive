<?php
/**
 * config.php
 *
 * BcAdminMakeResponsiveプラグインの基本情報および管理画面リンク定義
 *
 * @package    BcAdminMakeResponsive
 * @subpackage
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

return [
    'type' => 'Plugin',
    'title' => '管理画面 レスポンシブ化',
    'description' => 'baserCMS5系の管理画面をレスポンシブ化するプラグインです。また、管理テーマカラーを変更することもできます。',
    'author' => 'HATTA',
    'url' => 'https://hattantoco.com',
    'adminLink' => [
        'prefix' => 'Admin',
        'plugin' => 'BcAdminMakeResponsive',
        'controller' => 'BcAdminMakeResponsive',
        'action' => 'index',
    ],
    'installMessage' => '「管理画面 レスポンシブ化」設定画面が追加されます。',
];
