<form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="p-blog-sidebar__search-item">
    <input type="search" name="s" class="p-blog-sidebar__search-window" aria-label="ブログ内の検索キーワード">
    <button type="submit" class="p-blog-sidebar__search-button">
        <span class="p-blog-sidebar__search-icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/04_b_detail/icon-search.svg" alt="虫眼鏡">
        </span>
    </button>
</form>
