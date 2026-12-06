<?php
/**
 * bc_admin_make_responsive_toolbar_addcolorfiles.php
 *
 * 管理ツールバーおよびログイン画面用のカスタムテーマカラーCSSを読み込むエレメント
 *
 * @package    BcAdminMakeResponsive
 * @subpackage View/Element
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

/**
 * @var \BaserCore\View\BcAdminAppView $this
 */
$cssPath = \Cake\Core\Plugin::path('BcAdminMakeResponsive') . 'webroot' . DS . 'css' . DS . 'admin' . DS . 'addcolor_3rd_toolbar.css';
if (file_exists($cssPath)) {
    $href = $this->Url->build('/bc_admin_make_responsive/css/admin/addcolor_3rd_toolbar.css') . '?' . filemtime($cssPath);
    echo '<link rel="stylesheet" type="text/css" href="' . h($href) . '">';
}
