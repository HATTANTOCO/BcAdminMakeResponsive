<?php
/**
 * BcAdminMakeResponsive.php
 *
 * 管理画面レスポンシブ化プラグイン設定データのエンティティクラス
 *
 * @package    BcAdminMakeResponsive
 * @subpackage Model\Entity
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

declare(strict_types=1);

namespace BcAdminMakeResponsive\Model\Entity;

use Cake\ORM\Entity;

class BcAdminMakeResponsive extends Entity
{
    /**
     * 一括代入を許可するフィールド定義
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'flg_enable' => true,
        'admin_color_enable' => true,
        'admin_color_main' => true,
        'admin_color_sub' => true,
        'id' => false,
        'created' => false,
        'modified' => false,
    ];
}
