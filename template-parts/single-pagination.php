<?php
$previous_post = get_previous_post();
$next_post = get_next_post();

if (!$previous_post && !$next_post) {
    return;
}

$is_result = is_singular('result');
$fallback_image = get_template_directory_uri() . ($is_result
    ? '/img/04_b_detail/bd-kiji-pc.jpg'
    : '/img/00_common/no-image.png');
?>
<nav class="p-post-navigation<?php echo $is_result ? ' p-result-detail__navigation' : ''; ?>" aria-label="前後の記事">
    <?php foreach (array('prev' => $previous_post, 'next' => $next_post) as $direction => $adjacent_post) : ?>
        <?php
        if (!$adjacent_post) {
            continue;
        }
        $adjacent_id = $adjacent_post->ID;
        $label = $direction === 'prev' ? '◀︎ 前の記事' : '次の記事 ▶︎';
        $thumbnail = get_the_post_thumbnail($adjacent_id, 'medium', array('alt' => ''));
        ?>
        <a href="<?php echo esc_url(get_permalink($adjacent_id)); ?>" class="p-post-navigation__item p-post-navigation__item--<?php echo esc_attr($direction); ?>">
            <div class="p-post-navigation__label p-post-navigation__label--<?php echo esc_attr($direction); ?><?php echo $is_result ? ' p-result-detail__navigation-label' : ''; ?>">
                <p><?php echo esc_html($label); ?></p>
            </div>
            <div class="p-post-navigation__contents">
                <div class="p-post-navigation__image">
                    <?php if ($thumbnail) : ?>
                        <?php echo $thumbnail; ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url($fallback_image); ?>" alt="">
                    <?php endif; ?>
                </div>
                <div class="p-post-navigation__title<?php echo $is_result ? ' p-result-detail__navigation-title' : ''; ?>">
                    <p><?php echo esc_html(wp_trim_words(get_the_title($adjacent_id), 25, '...')); ?></p>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
</nav>
