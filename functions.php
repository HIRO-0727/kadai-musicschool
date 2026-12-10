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

// ブログ・卒業実績の一覧は公開日の降順で1ページ10件、検索結果はブログのみにする。
function kadai_musicschool_set_archive_query($query) {
  if (is_admin() || !$query->is_main_query()) {
    return;
  }

  if ($query->is_post_type_archive(array('blog', 'result'))) {
    $query->set('posts_per_page', 10);
    $query->set('orderby', array('date' => 'DESC', 'ID' => 'DESC'));
  }

  if ($query->is_search()) {
    $query->set('post_type', 'blog');
  }
}
add_action('pre_get_posts', 'kadai_musicschool_set_archive_query');

// ホームのパンくずを静的版と同じ表記にする。
function kadai_musicschool_breadcrumb_title($title, $types) {
  if (in_array('home', $types, true)) {
    return 'ホーム';
  }

  return $title;
}
add_filter('bcn_breadcrumb_title', 'kadai_musicschool_breadcrumb_title', 10, 2);

// 区切りがプラグインの初期値の場合も、静的版と同じ記号と間隔にする。
function kadai_musicschool_breadcrumb_separator($separator) {
  if (trim($separator) === '&gt;') {
    return '<span class="c-breadcrumb__separator" aria-hidden="true">＞</span>';
  }

  return $separator;
}
add_filter('bcn_display_separator', 'kadai_musicschool_breadcrumb_separator');

//管理画面で 投稿メニュー を非表示
function remove_menus () {
  global $menu;
  remove_menu_page( 'edit.php' );
}
add_action('admin_menu', 'remove_menus');

//管理画面「外観＞メニュー」 を表示
function register_my_menus()
{
  register_nav_menus(array(
    'primary' => 'Primary Menu',
    'footer'  => 'Footer Menu',
  ));
}
add_action('after_setup_theme', 'register_my_menus');
