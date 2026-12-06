<?php
/**
 * BcAdminMakeResponsive - index.php
 *
 * プラグインの設定画面（レスポンシブ有効化・カラーピッカーによるテーマカラー変更）を構成するビュー要素
 *
 * @package    BcAdminMakeResponsive
 * @subpackage View/Admin
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */
$this->BcBaser->css('vendor/colpick', false);
$this->BcBaser->js(['vendor/colpick'], false);
$this->BcAdmin->setTitle('管理画面 レスポンシブ化設定');
?>

<script type="text/javascript">
$(function () {
    $(".color-picker").each(function () {
        var color;
        if ($(this).val()) {
            $(this).css('border-right', '36px solid #' + $(this).val());
            color = $(this).val();
        } else {
            color = 'ffffff';
        }
        $(this).colpick({
            layout: 'hex',
            color: color,
            onSubmit: function (hsb, hex, rgb, el) {
                $(el).val(hex).css('border-right', '36px solid #' + hex);
                $(el).colpickHide();
            }
        });
    });
});
</script>

<style>
.alh-description {
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #eeeeea;
}
.alh-description ul {
    padding-left: 1.5em;
}
@media screen and (max-width: 499px) {
    #BcAdminMakeResponsiveTable .bca-form-table__input > span {
        display: block;
        margin-bottom: 8px;
    }
    #BcAdminMakeResponsiveTable .bca-form-table__input > span > small {
        display: inline-block;
        min-width: 4.5em;
    }
}
</style>

<div class="alh-description">
    <p>管理画面（BcAdminThird）のレスポンシブ化を有効にします。</p>
    <ul>
        <li>画面のレイアウトが崩れるなど表示がおかしい場合は、baserCMSおよびブラウザのキャッシュをクリアしてください。</li>
        <li>問題が改善しない場合は、チェックボックスをオフにしてください。</li>
    </ul>
    <br>
    <p>管理画面のテーマカラーを変更します。</p>
    <ul>
        <li>デフォルトの管理テーマカラーを変更することで、各種アイコン、ボタン、リンクカラー等を設定したテーマカラーに合わせて一括変更できます。</li>
    </ul>
</div>

<?= $this->BcAdminForm->create($entity) ?>
<?= $this->BcAdminForm->control('id', ['type' => 'hidden']) ?>

<table id="BcAdminMakeResponsiveTable" class="form-table bca-form-table">
    <tr>
        <th class="col-head bca-form-table__label">
            <?= $this->BcAdminForm->label('flg_enable', '管理画面 レスポンシブ化') ?>
        </th>
        <td class="col-input bca-form-table__input">
            <?= $this->BcAdminForm->control('flg_enable', [
                'type' => 'checkbox',
                'label' => '有効にする',
                'value' => 1,
            ]) ?>
            <?= $this->BcAdminForm->error('flg_enable') ?>
        </td>
    </tr>

    <tr>
        <th class="col-head bca-form-table__label">
            <?= __d('baser_core', '管理テーマカラー') ?>
        </th>
        <td class="col-input bca-form-table__input">
            <div style="margin-bottom: 8px;">
                <?= $this->BcAdminForm->control('admin_color_enable', [
                    'type' => 'checkbox',
                    'label' => '有効にする',
                    'value' => 1,
                ]) ?>
                <?= $this->BcAdminForm->error('admin_color_enable') ?>
            </div>
            <span>
                <small>[<?= __d('baser_core', 'メイン') ?>]</small>
                #<?= $this->BcAdminForm->control('admin_color_main', [
                    'type' => 'text',
                    'size' => 7,
                    'maxlength' => 6,
                    'class' => 'bca-textbox__input color-picker',
                ]) ?>
            </span>
            <span>
                <small>[<?= __d('baser_core', 'サブ') ?>]</small>
                #<?= $this->BcAdminForm->control('admin_color_sub', [
                    'type' => 'text',
                    'size' => 7,
                    'maxlength' => 6,
                    'class' => 'bca-textbox__input color-picker',
                ]) ?>
            </span>
            <i class="bca-icon--question-circle help bca-help"></i>
            <div class="bca-helptext" style="display: none;">
                デフォルトのスタイルは、メイン「#6fa83d」 サブ「#639536」になっています。
            </div>
        </td>
    </tr>
</table>

<div class="submit bca-actions">
    <?= $this->BcAdminForm->button(__d('baser_core', '保存'), [
        'div' => false,
        'class' => 'button bca-btn bca-actions__item',
        'data-bca-btn-type' => 'save',
        'data-bca-btn-size' => 'lg',
        'data-bca-btn-width' => 'lg',
    ]) ?>
</div>

<?= $this->BcAdminForm->end() ?>
