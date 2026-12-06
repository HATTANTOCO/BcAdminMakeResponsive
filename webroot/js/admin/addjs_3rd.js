/**
 * addjs_3rd.js
 *
 * 管理画面用レスポンシブ化JavaScript
 *
 * @package    BcAdminMakeResponsive
 * @subpackage JS
 * @author     HATTA <https://hattantoco.com>
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

$(function() {
    // 画面構成要素の動的生成
    $('#ContentsBody .bca-main__header').prepend(
        '<div class="toggle_btn"><span></span><span></span><span></span><span></span></div>'
    );
    $('#Wrap').append('<div id="mask"></div>');

    var $body = $('body');
    var $btn = $('.toggle_btn');
    var $mask = $('#mask');
    var $nav = $('.bca-nav');

    function closeSidebar() {
        $body.addClass('amr-close').removeClass('amr-open');
        window.scrollTo(0, 0);

        $nav.one('animationend', function(e) {
            if (e.target === this) {
                $body.removeClass('amr-close');
            }
        });
    }

    $btn.on('click', function() {
        if (!$body.hasClass('amr-open')) {
            $body.removeClass('amr-close').addClass('amr-open');
            window.scrollTo(0, 0);
        } else {
            closeSidebar();
        }
    });

    $mask.on('click', function() {
        closeSidebar();
    });
});
