<?php
/**
 * BcAdminMakeResponsiveTable.php
 *
 * 管理画面レスポンシブ化プラグインの設定・カスタムカラーCSS生成を管理するテーブルクラス
 *
 * @package    BcAdminMakeResponsive
 * @subpackage Model\Table
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

declare(strict_types=1);

namespace BcAdminMakeResponsive\Model\Table;

use BaserCore\Model\Table\AppTable;
use Cake\Core\Plugin;
use Cake\Validation\Validator;

class BcAdminMakeResponsiveTable extends AppTable
{
    /**
     * テーブル初期化処理
     *
     * @param array $config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('bc_admin_make_responsives');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    /**
     * バリデーションルール定義
     *
     * @param Validator $validator
     * @return Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->boolean('flg_enable')
            ->allowEmptyString('flg_enable');

        $validator
            ->boolean('admin_color_enable')
            ->allowEmptyString('admin_color_enable');

        $validator
            ->scalar('admin_color_main')
            ->maxLength('admin_color_main', 6)
            ->regex(
                'admin_color_main',
                '/^([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/',
                'メインカラーは3桁または6桁の16進数カラーコードで入力してください。'
            )
            ->allowEmptyString('admin_color_main');

        $validator
            ->scalar('admin_color_sub')
            ->maxLength('admin_color_sub', 6)
            ->regex(
                'admin_color_sub',
                '/^([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/',
                'サブカラーは3桁または6桁の16進数カラーコードで入力してください。'
            )
            ->allowEmptyString('admin_color_sub');

        return $validator;
    }

    /**
     * 設定の有効状態を取得
     *
     * @return mixed 有効フラグ(1) または null
     */
    public function getEnable()
    {
        $entity = $this->find()->first();
        return $entity->flg_enable ?? null;
    }

    /**
     * 設定データ一式を取得
     *
     * @return array|null 設定データの配列 または null
     */
    public function getSetdatas(): ?array
    {
        $entity = $this->find()->first();
        return $entity ? $entity->toArray() : null;
    }

    /**
     * 管理画面用のカスタムカラー設定CSSを生成・保存
     *
     * @param array $data 送信された設定データ
     * @return bool
     */
    public function addColorConfig(array $data): bool
    {
        return $this->generateColorCss($data, 'addcolorconfig.css', 'addcolor_3rd.css');
    }

    /**
     * 管理ツールバーおよびログイン画面用のカスタムカラー設定CSSを生成・保存
     *
     * @param array $data 送信された設定データ
     * @return bool
     */
    public function addColorConfigToolbar(array $data): bool
    {
        return $this->generateColorCss($data, 'addcolorconfig_toolbar.css', 'addcolor_3rd_toolbar.css');
    }

    /**
     * テンプレートCSSを読み込み、HEXおよびRGBカラーコードを置換してwebrootに出力
     *
     * @param array $data
     * @param string $templateFile
     * @param string $outputFile
     * @return bool
     */
    private function generateColorCss(array $data, string $templateFile, string $outputFile): bool
    {
        $pluginPath = Plugin::path('BcAdminMakeResponsive');
        $configPath = $pluginPath . 'src' . DS . 'Lib' . DS . $templateFile;

        if (!file_exists($configPath)) {
            return false;
        }

        $config = file_get_contents($configPath);
        $settings = [
            'ADMINMAIN' => 'admin_color_main',
            'ADMINSUB' => 'admin_color_sub',
        ];

        $formData = $data['BcAdminMakeResponsive'] ?? $data;

        foreach ($settings as $key => $setting) {
            $val = $formData[$setting] ?? '';
            $rgbKey = $key . '_RGB';

            if (is_string($val) && preg_match('/^([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $val)) {
                $rgbString = $this->hexToRgbString($val);
                // 部分一致を防ぐため、長いキー（_RGB）から先に置換
                $config = str_replace($rgbKey, $rgbString, $config);
                $config = str_replace($key, '#' . $val, $config);
            } else {
                $config = preg_replace("/\n.+?" . $rgbKey . ".+?\n/", "\n", $config);
                $config = preg_replace("/\n.+?" . $key . ".+?\n/", "\n", $config);
            }
        }

        $outputDir = $pluginPath . 'webroot' . DS . 'css' . DS . 'admin' . DS;
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        return file_put_contents($outputDir . $outputFile, $config) !== false;
    }

    /**
     * 16進数カラーコード（3桁または6桁）を "R, G, B" 形式の文字列に変換
     *
     * @param string $hex #なしの16進数カラーコード
     * @return string
     */
    private function hexToRgbString(string $hex): string
    {
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return "{$r}, {$g}, {$b}";
    }
}
