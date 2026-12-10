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

            <div class="p-thanks">
                <div class="l-inner">

                    <!-- イントロ -->
                    <div class="p-thanks__lead">
                        <p>
                            お問い合わせいただきありがとうございました。<br>
                            内容確認後、担当者よりメールにてご連絡いたします。
                        </p>
                    </div>

                    <!-- ホームへ戻るボタン -->
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-home__button l-home__button">
                        ホームへ戻る
                    </a>
                </div>
             </div>
        </main>

<?php get_footer(); ?>
