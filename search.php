<?php get_header(); ?>
        <main class="l-main">

            <?php get_template_part('template-parts/breadcrumbs'); ?>

            <!-- 検索結果一覧セクション -->
            <section class="p-search">
                <div class="l-inner">
                    <?php $search_keyword = get_search_query(false); ?>
                    <?php if ('' === trim($search_keyword)) : ?>
                        <div class="p-search__no-result">
                            <p>検索キーワードが未入力です。</p>
                            <button type="button" class="c-home__button" onclick="history.back()">戻る</button>
                        </div>
                    <?php elseif (!have_posts()) : ?>
                        <div class="p-search__no-result">
                            <p>検索されたキーワードにマッチする<br class="sp">記事はありませんでした。</p>
                            <button type="button" class="c-home__button" onclick="history.back()">戻る</button>
                        </div>
                    <?php else : ?>
                        <div class="p-search__results">
                            <div class="p-search__summary">
                                <p>「<span class="p-search__bold"><?php echo esc_html($search_keyword); ?></span>」の検索結果</p>
                            </div>
                            <div class="p-search__count">
                                <p><?php echo (int) $wp_query->found_posts; ?>件</p>
                            </div>
                        </div>
                        <div class="p-search__contents p-article-list">
                            <?php while (have_posts()) : the_post(); ?>
                                <?php $terms = get_the_terms(get_the_ID(), 'blog_cate'); ?>
                                <a class="p-article-list__item" href="<?php the_permalink(); ?>">
                                    <div class="p-article-list__image">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail(); ?>
                                        <?php else : ?>
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/00_common/no-image.png'); ?>" alt="No image">
                                        <?php endif; ?>
                                        <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                                            <div class="p-article-list__caption c-label">
                                                <p><?php echo esc_html($terms[0]->name); ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-article-list__textarea">
                                        <div class="p-article-list__title">
                                            <h2><?php echo esc_html(wp_trim_words(get_the_title(), 26, '...')); ?></h2>
                                        </div>
                                        <div class="p-article-list__date">
                                            <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                                        </div>
                                        <div class="p-article-list__desc">
                                            <p><?php echo esc_html(wp_trim_words(get_the_content(), 120, '...')); ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        </div>
                        <?php
                        if (function_exists('wp_pagenavi')) {
                            $pagination = wp_pagenavi(array(
                                'wrapper_tag' => 'nav',
                                'wrapper_class' => 'p-search__pagination c-pagination wp-pagenavi',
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
                    <?php endif; ?>
                </div>
            </section>


            <?php get_template_part('template-parts/fix-area'); ?>
        </main>

<?php get_footer(); ?>
