<?php
/**
 * 20261205000000_CreateBcAdminMakeResponsives.php
 *
 * bc_admin_make_responsivesテーブルを作成するマイグレーションクラス
 *
 * @package    BcAdminMakeResponsive
 * @subpackage Migrations
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

declare(strict_types=1);

use BaserCore\Database\Migration\BcMigration;

/**
 * CreateBcAdminMakeResponsives
 */
class CreateBcAdminMakeResponsives extends BcMigration
{
    /**
     * テーブル作成処理
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('bc_admin_make_responsives', [
            'id' => false,
            'primary_key' => ['id'],
        ]);
        $table->addColumn('id', 'integer', [
            'autoIncrement' => true,
            'default' => null,
            'limit' => 11,
            'null' => false,
            'comment' => 'ID',
        ]);
        $table->addColumn('flg_enable', 'boolean', [
            'default' => null,
            'null' => true,
            'comment' => 'レスポンシブ有効化',
        ]);
        $table->addColumn('admin_color_enable', 'boolean', [
            'default' => null,
            'null' => true,
            'comment' => 'テーマカラー有効化',
        ]);
        $table->addColumn('admin_color_main', 'text', [
            'default' => null,
            'null' => true,
            'comment' => 'メインカラー',
        ]);
        $table->addColumn('admin_color_sub', 'text', [
            'default' => null,
            'null' => true,
            'comment' => 'サブカラー',
        ]);
        $table->addColumn('modified', 'datetime', [
            'default' => null,
            'null' => true,
            'comment' => '更新日時',
        ]);
        $table->addColumn('created', 'datetime', [
            'default' => null,
            'null' => true,
            'comment' => '作成日時',
        ]);
        $table->addPrimaryKey(['id']);
        $table->create();
    }
}
