<!-- サイドバー -->
<aside class="p-blog-sidebar">
    <div class="p-blog-sidebar__mailmag">
        <div class="c-title-banner">
            <p>無料メールマガジン</p>
        </div>
        <div class="p-blog-sidebar__mailmag-contents">
            <a href="#" class="p-blog-sidebar__mailmag-adbanner">
                バナー広告
            </a>
        </div>
    </div>
    <div class="p-blog-sidebar__search">
        <div class="c-title-banner">
            <p>ブログ内を検索</p>
        </div>
        <div class="p-blog-sidebar__search-contents">
            <form action="./search.html" class="p-blog-sidebar__search-item">
                <input type="search" name="q" class="p-blog-sidebar__search-window" aria-label="ブログ内の検索キーワード">
                <button type="submit" class="p-blog-sidebar__search-button">
                    <span class="p-blog-sidebar__search-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-search.svg" alt="虫眼鏡">
                    </span>
                </button>
            </form>

        </div>
    </div>
    <?php
    $recommend_query = new WP_Query(array(
        'post_type' => 'blog',
        'post_status' => 'publish',
        'posts_per_page' => 3,
        'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
        'no_found_rows' => true,
        'tax_query' => array(
            array(
                'taxonomy' => 'blog_recommend',
                'field' => 'slug',
                'terms' => 'recommend',
                'include_children' => false,
            ),
        ),
    ));
    ?>
    <?php if ($recommend_query->have_posts()) : ?>
        <div class="p-blog-sidebar__recommend">
            <div class="c-title-banner">
                <p>おすすめの記事</p>
            </div>
            <div class="p-blog-sidebar__recommend-contents">
                <?php while ($recommend_query->have_posts()) : $recommend_query->the_post(); ?>
                    <a href="<?php echo esc_url(get_permalink()); ?>" class="p-blog-sidebar__recommend-item">
                        <div class="p-blog-sidebar__recommend-image">
                            <?php the_post_thumbnail('medium', array('alt' => '', 'sizes' => '(min-width: 768px) 95px, 160px')); ?>
                        </div>
                        <div class="p-blog-sidebar__recommend-desc">
                            <p><?php echo esc_html(wp_trim_words(get_the_title(), 15, '...')); ?></p>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>
    <div class="p-blog-sidebar__category">
        <div class="c-title-banner">
            <p>カテゴリー</p>
        </div>
        <div class="p-blog-sidebar__category-contents">
            <?php
            $blog_categories = get_terms(array(
                'taxonomy' => 'blog_cate',
                'hide_empty' => true,
                'hierarchical' => false,
            ));
            ?>
            <?php if (!is_wp_error($blog_categories)) : ?>
                <?php foreach ($blog_categories as $blog_category) : ?>
                    <?php
                    $category_url = get_term_link($blog_category);
                    if (is_wp_error($category_url)) {
                        continue;
                    }
                    ?>
                    <div class="p-blog-sidebar__category-item">
                        <a href="<?php echo esc_url($category_url); ?>" class="p-blog-sidebar__category-link">
                            <p><?php echo esc_html($blog_category->name); ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</aside>
