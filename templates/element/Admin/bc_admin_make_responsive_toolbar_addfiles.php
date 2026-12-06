<?php
/**
 * bc_admin_make_responsive_toolbar_addfiles.php
 *
 * 管理ツールバーおよびログイン画面用のレスポンシブ化CSSを読み込むエレメント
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
echo $this->BcBaser->css('BcAdminMakeResponsive.admin/addstyle_3rd_toolbar', ['block' => false]);
