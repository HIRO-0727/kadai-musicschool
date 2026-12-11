<?php get_header(); ?>
        <main class="l-main">
            <!-- FVセクション -->
            <div class="c-fv">
                <div class="c-fv__image">
                    <picture>
                        <source media="(min-width: 768px)" srcset="<?php echo esc_url(get_template_directory_uri() . '/img/07_404/404-pc.jpg'); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/07_404/404-sp.jpg'); ?>" alt="404">
                    </picture>
                </div>
                <div class="c-fv__contents">
                    <h1 class="c-fv__catch">404 not found</h1>
                </div>

            </div>

            <div class="p-404">
                <div class="l-inner">

                    <!-- イントロ -->
                    <div class="p-404__lead">
                        <p>
                            申し訳ございませんが、お探しのページが見つかりませんでした。<br>
                            お探しのページは一時的に表示ができない状態にあるか、移動または削除された可能性があります。
                        </p>
                    </div>

                    <!-- ホームへ戻るボタン -->
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-home__button l-home__button--404">
                        ホームへ戻る
                    </a>
                </div>
             </div>
        </main>

<?php get_footer(); ?>
