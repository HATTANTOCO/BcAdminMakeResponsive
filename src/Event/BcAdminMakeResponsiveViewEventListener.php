<?php
/**
 * BcAdminMakeResponsiveViewEventListener.php
 *
 * baserCMS5系の管理画面および管理ツールバーにレスポンシブ・カラー用アセットを読み込むイベントリスナー
 *
 * @package    BcAdminMakeResponsive
 * @subpackage Event
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

declare(strict_types=1);

namespace BcAdminMakeResponsive\Event;

use BaserCore\Event\BcViewEventListener;
use BaserCore\Utility\BcUtil;
use Cake\Event\EventInterface;
use Cake\ORM\TableRegistry;

class BcAdminMakeResponsiveViewEventListener extends BcViewEventListener
{
    public $events = [
        'beforeLayout',
    ];

    /**
     * レイアウト描画前にCSS・JSアセットをビューへ追加
     *
     * @param EventInterface $event
     * @return void
     */
    public function beforeLayout(EventInterface $event): void
    {
        $view = $event->getSubject();

        $table = TableRegistry::getTableLocator()->get('BcAdminMakeResponsive.BcAdminMakeResponsive');
        $setdatas = $table->getSetdatas();

        if (empty($setdatas)) {
            return;
        }

        $responsiveEnabled = (isset($setdatas['flg_enable']) && (int)$setdatas['flg_enable'] === 1);
        $colorEnabled = (isset($setdatas['admin_color_enable']) && (int)$setdatas['admin_color_enable'] === 1);

        if (!$responsiveEnabled && !$colorEnabled) {
            return;
        }

        $request = $view->getRequest();
        $isAdmin = BcUtil::isAdminSystem() || ($request && $request->getParam('prefix') === 'Admin');

        $adminMakeResponsive = '';

        if (BcUtil::loginUser()) {
            // ログイン時
            if ($isAdmin) {
                // 管理画面用アセット
                if ($responsiveEnabled) {
                    $adminMakeResponsive .= $view->element('BcAdminMakeResponsive.Admin/bc_admin_make_responsive_addfiles', ['setdatas' => $setdatas]);
                }
                if ($colorEnabled) {
                    $adminMakeResponsive .= $view->element('BcAdminMakeResponsive.Admin/bc_admin_make_responsive_addcolorfiles', ['setdatas' => $setdatas]);
                }
            } else {
                // ユーザー画面上の管理ツールバー用アセット
                if ($responsiveEnabled) {
                    $adminMakeResponsive .= $view->element('BcAdminMakeResponsive.Admin/bc_admin_make_responsive_toolbar_addfiles', ['setdatas' => $setdatas]);
                }
                if ($colorEnabled) {
                    $adminMakeResponsive .= $view->element('BcAdminMakeResponsive.Admin/bc_admin_make_responsive_toolbar_addcolorfiles', ['setdatas' => $setdatas]);
                }
            }
        } else {
            // ログオフ時（ログイン画面対象）
            if ($isAdmin) {
                if ($responsiveEnabled) {
                    $adminMakeResponsive .= $view->element('BcAdminMakeResponsive.Admin/bc_admin_make_responsive_toolbar_addfiles', ['setdatas' => $setdatas]);
                }
                if ($colorEnabled) {
                    $adminMakeResponsive .= $view->element('BcAdminMakeResponsive.Admin/bc_admin_make_responsive_toolbar_addcolorfiles', ['setdatas' => $setdatas]);
                }
            }
        }

        if (!empty($adminMakeResponsive)) {
            $view->append('css', $adminMakeResponsive);
        }
    }
}
