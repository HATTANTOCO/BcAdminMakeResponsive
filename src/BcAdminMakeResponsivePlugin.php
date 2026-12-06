<?php
/**
 * BcAdminMakeResponsivePlugin.php
 *
 * BcAdminMakeResponsiveプラグインの初期化・ルーティング定義クラス
 *
 * @package    BcAdminMakeResponsive
 * @subpackage
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

declare(strict_types=1);

namespace BcAdminMakeResponsive;

use BcAdminMakeResponsive\Event\BcAdminMakeResponsiveViewEventListener;
use BaserCore\BcPlugin;
use Cake\Core\PluginApplicationInterface;
use Cake\Event\EventManager;
use Cake\Routing\RouteBuilder;

class BcAdminMakeResponsivePlugin extends BcPlugin
{
    /**
     * プラグイン初期化処理
     *
     * @param PluginApplicationInterface $app
     * @return void
     */
    public function bootstrap(PluginApplicationInterface $app): void
    {
        parent::bootstrap($app);

        // ビューイベントリスナーの登録
        EventManager::instance()->on(new BcAdminMakeResponsiveViewEventListener());
    }

    /**
     * 管理画面用のルーティング設定
     *
     * @param RouteBuilder $routes
     * @return void
     */
    public function routes(RouteBuilder $routes): void
    {
        $routes->prefix('Admin', function (RouteBuilder $builder) {
            $builder->plugin('BcAdminMakeResponsive', ['path' => '/bc-admin-make-responsive'], function (RouteBuilder $builder) {
                $builder->connect('/', ['controller' => 'BcAdminMakeResponsive', 'action' => 'index']);
                $builder->fallbacks();
            });
        });

        parent::routes($routes);
    }
}
