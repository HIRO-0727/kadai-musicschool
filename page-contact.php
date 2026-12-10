<?php get_header(); ?>
        <main class="l-main">
            <!-- FVセクション -->
            <div class="c-fv">
                <div class="c-fv__image">
                    <picture>
                        <source media="(min-width: 768px)" srcset="<?php echo esc_url(get_template_directory_uri() . '/img/05_contact/contact-fv-pc.jpg'); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/05_contact/contact-fv-sp.jpg'); ?>" alt="お問い合わせ">
                    </picture>
                </div>
                <div class="c-fv__contents">
                    <h1 class="c-fv__catch">お問い合わせ</h1>
                </div>

            </div>
            <?php get_template_part('template-parts/breadcrumbs'); ?>

            <!-- イントロ -->
            <div class="p-contact">
                <div class="l-inner">
                    <div class="p-contact__lead">
                        <p>
                            当校に関するご質問・ご相談・資料請求は下記のフォームからお気軽にお問い合わせください。<br>
                            通常３営業日以内にメールにてご連絡させていただきます。
                        </p>
                    </div>

                    <!-- お問い合わせフォーム -->
                    <div class="p-contact__form">
                        <?php
                        if (have_posts()) :
                            while (have_posts()) : the_post();
                                remove_filter('the_content', 'wpautop');
                                the_content();
                            endwhile;
                        endif;
                        ?>
                    </div>
                </div>
             </div>
            <?php get_template_part('template-parts/fix-area'); ?>
        </main>

<?php get_footer(); ?>
