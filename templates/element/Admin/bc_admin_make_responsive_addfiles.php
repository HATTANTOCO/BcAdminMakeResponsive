<?php
/**
 * bc_admin_make_responsive_addfiles.php
 *
 * 管理画面用のレスポンシブ化CSS・JSを読み込むエレメント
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
echo $this->BcBaser->css('BcAdminMakeResponsive.admin/addstyle_3rd', ['block' => false]);
echo $this->BcBaser->js('BcAdminMakeResponsive.admin/addjs_3rd', ['block' => false]);
