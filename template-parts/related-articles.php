<?php
$current_post_id = get_the_ID();
$post_type = get_post_type($current_post_id);
$taxonomy_map = array(
    'blog' => 'blog_cate',
    'result' => 'genre',
);

if (!isset($taxonomy_map[$post_type])) {
    return;
}

$taxonomy = $taxonomy_map[$post_type];
$current_terms = get_the_terms($current_post_id, $taxonomy);

if (empty($current_terms) || is_wp_error($current_terms)) {
    return;
}

$related_query = new WP_Query(array(
    'post_type' => $post_type,
    'post_status' => 'publish',
    'posts_per_page' => 3,
    'post__not_in' => array($current_post_id),
    'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
    'no_found_rows' => true,
    'tax_query' => array(
        array(
            'taxonomy' => $taxonomy,
            'field' => 'term_id',
            'terms' => wp_list_pluck($current_terms, 'term_id'),
            'include_children' => false,
        ),
    ),
));

if (!$related_query->have_posts()) {
    return;
}

$is_result = $post_type === 'result';
$theme_uri = get_template_directory_uri();
?>
<div class="p-related-posts">
    <div class="c-title-banner c-title-banner--related">
        <h2>関連記事</h2>
    </div>
    <div class="p-related-posts__contents<?php echo $is_result ? '' : ' p-blog-detail__related-contents'; ?>">
        <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
            <?php
            $related_terms = get_the_terms(get_the_ID(), $taxonomy);
            $thumbnail = get_the_post_thumbnail(get_the_ID(), 'medium', array(
                'alt' => '',
                'sizes' => $is_result ? '(min-width: 768px) 260px, 160px' : '(min-width: 768px) 200px, 160px',
            ));
            ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="p-related-posts__item">
                <div class="p-related-posts__image <?php echo $is_result ? 'p-result-detail__related-image' : 'p-blog-detail__related-image'; ?>">
                    <?php if ($thumbnail) : ?>
                        <?php echo $thumbnail; ?>
                    <?php elseif ($is_result) : ?>
                        <picture>
                            <source media="(min-width: 768px)" srcset="<?php echo esc_url($theme_uri . '/img/09_result_details/result_detail_eyecatch-pc.jpg'); ?>">
                            <img src="<?php echo esc_url($theme_uri . '/img/09_result_details/result_detail_eyecatch-sp.jpg'); ?>" alt="">
                        </picture>
                    <?php else : ?>
                        <img src="<?php echo esc_url($theme_uri . '/img/00_common/no-image.png'); ?>" alt="">
                    <?php endif; ?>
                    <?php if (!empty($related_terms) && !is_wp_error($related_terms)) : ?>
                        <div class="p-related-posts__label<?php echo $is_result ? ' p-result-detail__related-label' : ''; ?> c-label">
                            <p><?php echo esc_html($related_terms[0]->name); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-related-posts__text">
                    <div class="p-related-posts__title<?php echo $is_result ? '' : ' p-blog-detail__related-title'; ?>">
                        <h3><?php echo esc_html(wp_strip_all_tags(get_the_title())); ?></h3>
                    </div>
                    <div class="p-related-posts__date">
                        <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                    </div>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
</div>
<?php wp_reset_postdata(); ?>
