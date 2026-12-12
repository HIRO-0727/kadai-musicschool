<?php $is_contact_page = is_page('contact'); ?>
<!-- お問い合わせ・トップへ戻るボタン -->
<div class="p-footer-actions p-footer-actions--sticky<?php echo $is_contact_page ? ' p-footer-actions--contact' : ''; ?>">
    <?php if (!$is_contact_page) : ?>
        <div class="p-footer-actions__inquiry">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="c-inquiry">お問い合わせ</a>
        </div>
    <?php endif; ?>
    <a href="#" class="c-top p-footer-actions__top">
        <div class="btn__top-icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/01_top/arrow-top.svg" alt="トップへ戻る">
        </div>
    </a>
</div>
