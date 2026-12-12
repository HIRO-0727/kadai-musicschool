<?php get_header(); ?>
        <main class="l-main">
            <!-- FVセクション -->
            <div class="c-fv">
                <div class="c-fv__image">
                    <picture>
                        <source media="(min-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/img/03_bl/bl-fv-pc.jpg">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/03_bl/bl-fv-sp.jpg" alt="音楽で生きるを叶える">
                    </picture>
                </div>
                <div class="c-fv__contents">
                    <h1 class="c-fv__catch">ブログ</h1>
                </div>

            </div>
            <?php get_template_part('template-parts/breadcrumbs'); ?>

            <!-- ブログ一覧セクション -->
            <section class="p-blog-list p-blog-list--archive p-blog-list--category">
                <div class="l-inner">
                    <div class="c-section-title">
                        <?php
                        $term = get_queried_object();
                        $term_name = isset($term->name) ? $term->name : 'カテゴリー名不明';
                        ?>
                        <h2><?php echo esc_html($term_name); ?></h2>
                    </div>
                    <div class="p-blog-list__contents p-article-list">
                        <?php if (have_posts()) : ?>
                            <?php while (have_posts()) : the_post(); ?>
                                <?php
                                $terms = get_the_terms(get_the_ID(), 'blog_cate');
                                $thumbnail = get_the_post_thumbnail(get_the_ID(), 'medium', array(
                                    'alt' => '',
                                    'sizes' => '(min-width: 768px) 260px, calc(100vw - 40px)',
                                ));
                                ?>
                                <a class="p-article-list__item" href="<?php echo esc_url(get_permalink()); ?>">
                                    <div class="p-article-list__image">
                                        <?php if ($thumbnail) : ?>
                                            <?php echo $thumbnail; ?>
                                        <?php else : ?>
                                            <picture>
                                                <source media="(min-width: 768px)" srcset="<?php echo esc_url(get_template_directory_uri() . '/img/03_bl/bl-guitar-pc.jpg'); ?>">
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/img/03_bl/bl-guitar-sp.jpg'); ?>" alt="">
                                            </picture>
                                        <?php endif; ?>
                                        <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                                            <div class="p-article-list__caption c-label">
                                                <p><?php echo esc_html($terms[0]->name); ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-article-list__textarea">
                                        <div class="p-article-list__title">
                                            <h3><?php echo esc_html(wp_trim_words(get_the_title(), 26, '...')); ?></h3>
                                        </div>
                                        <div class="p-article-list__date">
                                            <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                                        </div>
                                        <div class="p-article-list__desc">
                                            <p><?php echo esc_html(wp_trim_words(strip_shortcodes(get_the_content()), 120, '...')); ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                    <?php
                    if (function_exists('wp_pagenavi')) {
                        $pagination = wp_pagenavi(array(
                            'wrapper_tag' => 'nav',
                            'wrapper_class' => 'p-blog-list__pagination c-pagination wp-pagenavi',
                            'echo' => false,
                        ));

                        if ($pagination) {
                            $pager = new WP_HTML_Tag_Processor($pagination);
                            if ($pager->next_tag('NAV')) {
                                $pager->set_attribute('aria-label', 'ページ送り');
                                $pager->remove_attribute('role');
                            }

                            echo $pager->get_updated_html();
                        }
                    }
                    ?>

                </div>


            </section>


            <?php get_template_part('template-parts/fix-area'); ?>
        </main>

<?php get_footer(); ?>
