<?php
// --------------------------------------------------
// 最初の設定
// --------------------------------------------------
function custom_theme_setup() {
  add_theme_support('title-tag');
  add_theme_support('automatic-feed-links');
  add_theme_support('post-thumbnails');
  add_theme_support(
    'html5',
    array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script'
    )
  );
  add_theme_support('wp-block-styles');
  add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'custom_theme_setup');

// --------------------------------------------------
// CSSとJavaScriptの読み込み
// --------------------------------------------------
function kadai_musicschool_enqueue_assets() {
  $is_top_page = is_front_page();
  $style_dependencies = array();

  // 既存のスクリプトがグローバルの $ を使うため、CDN版のjQueryを読み込む。
  wp_deregister_script('jquery');
  wp_enqueue_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js', array(), null, true);

  if ($is_top_page) {
    $swiper_url = 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min';
    wp_enqueue_style('kadai-musicschool-swiper', $swiper_url . '.css', array(), null);
    wp_enqueue_script('kadai-musicschool-swiper', $swiper_url . '.js', array(), null, true);
    $style_dependencies[] = 'kadai-musicschool-swiper';
  }

  wp_enqueue_style(
    'kadai-musicschool-style',
    get_theme_file_uri('/css/style.css'),
    $style_dependencies,
    filemtime(get_theme_file_path('/css/style.css'))
  );
  wp_enqueue_style(
    'kadai-musicschool-fonts',
    'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Noto+Serif+JP:wght@200..900&display=swap',
    array(),
    null
  );

  wp_enqueue_script(
    'kadai-musicschool-main',
    get_theme_file_uri('/js/main.js'),
    array('jquery'),
    filemtime(get_theme_file_path('/js/main.js')),
    true
  );

  if ($is_top_page) {
    wp_enqueue_script(
      'kadai-musicschool-top',
      get_theme_file_uri('/js/top.js'),
      array('jquery', 'kadai-musicschool-swiper'),
      filemtime(get_theme_file_path('/js/top.js')),
      true
    );
  }
}
add_action('wp_enqueue_scripts', 'kadai_musicschool_enqueue_assets');
