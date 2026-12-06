<?php
/**
 * BcAdminMakeResponsiveController.php
 *
 * baserCMS5系の管理画面および管理ツールバーの設定を管理するコントローラー
 *
 * @package    BcAdminMakeResponsive
 * @subpackage Controller
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

declare(strict_types=1);

namespace BcAdminMakeResponsive\Controller\Admin;

use BaserCore\Controller\Admin\BcAdminAppController;
use Cake\ORM\TableRegistry;

class BcAdminMakeResponsiveController extends BcAdminAppController
{
    /**
     * 設定画面の初期表示および更新処理
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        $table = TableRegistry::getTableLocator()->get('BcAdminMakeResponsive.BcAdminMakeResponsive');
        $entity = $table->find()->first() ?? $table->newEmptyEntity();

        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->request->getData();
            $entity = $table->patchEntity($entity, $data);

            // DB保存成功後にカスタムカラーCSSを生成・保存
            if ($table->save($entity)) {
                $table->addColorConfig($data);
                $table->addColorConfigToolbar($data);
                $this->BcMessage->setSuccess('管理画面 レスポンシブ化プラグインの設定を更新しました。');
                return $this->redirect(['action' => 'index']);
            } else {
                $this->BcMessage->setError('エラーが発生しました。入力内容を確認してください。');
            }
        }

        $this->set([
            'entity' => $entity,
            'flg_enable' => $table->getEnable(),
        ]);
        $this->setTitle('管理画面 レスポンシブ化設定');
    }
}
