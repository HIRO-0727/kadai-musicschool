<?php get_header(); ?>
        <main class="l-main">
            <!-- パンくずリスト -->
            <nav class="c-breadcrumb c-breadcrumb--linked c-breadcrumb--tall p-blog-breadcrumb" aria-label="パンくずリスト">
                <div class="l-inner c-breadcrumb__inner">
                    <ol class="c-breadcrumb__list">
                        <li class="c-breadcrumb__item p-blog-breadcrumb__home"><a class="c-breadcrumb__link" href="./index.html">ホーム</a><span class="c-breadcrumb__separator" aria-hidden="true">＞</span></li>
                        <li class="c-breadcrumb__item p-blog-breadcrumb__blog"><a class="c-breadcrumb__link" href="./blog_list.html">ブログ</a><span class="c-breadcrumb__separator" aria-hidden="true">＞</span></li>
                        <li class="c-breadcrumb__item p-blog-breadcrumb__category"><a class="c-breadcrumb__link" href="./blog_list.html">ギター</a><span class="c-breadcrumb__separator" aria-hidden="true">＞</span></li>
                        <li class="c-breadcrumb__item p-blog-breadcrumb__article"><span class="c-breadcrumb__current" aria-current="page">アルペジオが劇的に向上する３つの習慣</span></li>
                    </ol>
                </div>
            </nav>
            <div class="l-inner">
                <div class="p-blog-detail">
                    <!-- ブログ本文 -->
                    <div class="p-blog-detail__main">
                        <?php
                        if (have_posts()) :
                            while (have_posts()) :
                                the_post();
                        ?>
                        <article class="p-blog-detail__arpeggio">
                            <section class="p-blog-detail__headline">
                                <div class="p-blog-detail__eyecatch">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large'); ?>
                                    <?php else : ?>
                                        <picture>
                                            <source media="(min-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/bd-guitar-pc.jpg">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/bd-guitar-sp.jpg" alt="">
                                        </picture>
                                    <?php endif; ?>
                                    <?php $terms = get_the_terms(get_the_ID(), 'blog_cate'); ?>
                                    <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                                        <div class="p-blog-detail__caption c-label">
                                            <p><?php echo esc_html($terms[0]->name); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="p-blog-detail__title">
                                    <h1><?php the_title(); ?></h1>
                                </div>
                                <div class="p-blog-detail__date">
                                    <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                                </div>
                                <div class="p-blog-detail__sns">
                                    <?php
                                    $share_url = rawurlencode(get_permalink());
                                    $share_title = wp_strip_all_tags(get_the_title());
                                    $share_title = rawurlencode(html_entity_decode($share_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                                    ?>
                                    <a href="<?php echo esc_url('https://www.facebook.com/sharer/sharer.php?u=' . $share_url); ?>" class="p-blog-detail__sns-link" target="_blank" rel="noopener noreferrer">
                                        <picture>
                                            <source media="(min-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-fb-pc.svg">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-fb-sp.svg" alt="Facebook">
                                        </picture>
                                    </a>
                                    <a href="<?php echo esc_url('https://x.com/intent/tweet?url=' . $share_url . '&text=' . $share_title); ?>" class="p-blog-detail__sns-link" target="_blank" rel="noopener noreferrer">
                                        <picture>
                                            <source media="(min-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-twitter-pc.svg">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-twitter-sp.svg" alt="X">
                                        </picture>
                                    </a>
                                    <a href="<?php echo esc_url('https://b.hatena.ne.jp/add?mode=confirm&url=' . $share_url . '&title=' . $share_title); ?>" class="p-blog-detail__sns-link" target="_blank" rel="noopener noreferrer">
                                        <picture>
                                            <source media="(min-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-hatena-pc.svg">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-hatena-sp.svg" alt="はてなブックマーク">
                                        </picture>
                                    </a>
                                    <a href="<?php echo esc_url('https://social-plugins.line.me/lineit/share?url=' . $share_url); ?>" class="p-blog-detail__sns-link" target="_blank" rel="noopener noreferrer">
                                        <picture>
                                            <source media="(min-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-line-pc.svg">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-line-sp.svg" alt="LINE">
                                        </picture>
                                    </a>
                                    <a href="https://support.mozilla.org/ja/kb/Future-of-pocket" class="p-blog-detail__sns-link" target="_blank" rel="noopener noreferrer">
                                        <picture>
                                            <source media="(min-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-pocket-pc.svg">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-pocket-sp.svg" alt="Pocketのサービス終了案内">
                                        </picture>
                                    </a>
                                </div>
                            </section>
                            <div class="p-blog-detail__body">
                                <?php the_content(); ?>
                            </div>
                        </article>

                        <!-- 前後の記事・関連記事 -->
                        <div class="p-blog-detail__reference">
                            <?php get_template_part('template-parts/single-pagination'); ?>

                            <?php get_template_part('template-parts/related-articles'); ?>
                        </div>
                        <?php
                            endwhile;
                        endif;
                        ?>
                    </div>

                    <?php get_sidebar(); ?>
                </div>
            </div>

            <?php get_template_part('template-parts/fix-area'); ?>
        </main>

<?php get_footer(); ?>
