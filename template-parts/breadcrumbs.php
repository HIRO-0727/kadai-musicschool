<?php
if (!function_exists('bcn_display')) {
    return;
}

$trail = bcn_display(true);
if (!$trail) {
    return;
}

$class = trim('c-breadcrumb c-breadcrumb--linked ' . ($args['class'] ?? ''));
$breadcrumbs = new WP_HTML_Tag_Processor($trail);

// ページ番号付きのパンくずでは、最後のページ番号を現在地にする。
while ($breadcrumbs->next_tag()) {
    if ($breadcrumbs->has_class('current-item') || $breadcrumbs->has_class('paged')) {
        $breadcrumbs->set_bookmark('current');
    }
}
if ($breadcrumbs->has_bookmark('current') && $breadcrumbs->seek('current')) {
    $breadcrumbs->set_attribute('aria-current', 'page');
}
?>
<nav class="<?php echo esc_attr($class); ?>" aria-label="パンくずリスト">
    <div class="l-inner c-breadcrumb__inner">
        <div class="c-breadcrumb__list c-breadcrumb__list--navxt" tabindex="0" vocab="https://schema.org/" typeof="BreadcrumbList">
            <?php echo $breadcrumbs->get_updated_html(); ?>
        </div>
    </div>
</nav>
