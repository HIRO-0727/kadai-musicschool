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

// --------------------------------------------------
// タイトルとメタディスクリプションの出力
// --------------------------------------------------
function kadai_musicschool_get_archive_name() {
  if (is_category()) {
    return single_cat_title('', false);
  }

  if (is_tax()) {
    return single_term_title('', false);
  }

  if (is_post_type_archive()) {
    return post_type_archive_title('', false);
  }

  return get_the_archive_title();
}

function kadai_musicschool_document_title($title) {
  if ($title !== '') {
    return $title;
  }

  $site_name = 'きたむらミュージックスクール';

  if (is_front_page()) {
    return $site_name . ' | 「音楽で生きる」を叶える ミュージックスクール';
  }

  if (is_archive()) {
    $page_title = kadai_musicschool_get_archive_name() . '一覧ページ';
    $paged = (int) get_query_var('paged');
    if ($paged > 1) {
      $page_title .= ' ' . $paged . 'ページ目';
    }
  } elseif (is_search()) {
    $page_title = '検索結果';
  } elseif (is_404()) {
    $page_title = 'お探しのページはございません';
  } else {
    $page_title = get_the_title();
  }

  return esc_html($page_title . ' | ' . $site_name);
}
add_filter('pre_get_document_title', 'kadai_musicschool_document_title');

function kadai_musicschool_meta_description() {
  $description_prefix = 'きたむらミュージックスクール公式ホームページの';

  if (is_front_page()) {
    $description = '「音楽で生きる」を叶える ミュージックスクール「きたむらミュージックスクール」の公式ホームページです。';
  } elseif (is_single()) {
    $post_id = get_queried_object_id();
    if (has_excerpt($post_id) || post_password_required($post_id)) {
      $description = get_the_excerpt($post_id);
    } else {
      $content = wp_strip_all_tags(get_the_content(null, false, $post_id));
      $content = preg_replace('/\s+/u', '', $content);
      $description = mb_substr($content, 0, 120, 'UTF-8');
    }
  } elseif (is_archive()) {
    $description = $description_prefix . kadai_musicschool_get_archive_name() . '一覧ページです。';
  } elseif (is_search()) {
    $description = $description_prefix . '検索結果ページです。';
  } elseif (is_404()) {
    $description = $description_prefix . '404ページです。';
  } else {
    $description = $description_prefix . get_the_title() . 'ページです。';
  }

  if ($description !== '') {
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  }
}
add_action('wp_head', 'kadai_musicschool_meta_description', 1);

remove_action('wp_head', 'wp_generator');// WordPressのバージョン
remove_action('wp_head', 'feed_links', 2);//フィードリンク
remove_action('wp_head', 'feed_links_extra', 3);// アーカイブページ用フィードへのリンク
remove_action('wp_head', 'rsd_link');// 外部から編集するためのAPI
remove_action('wp_head', 'wlwmanifest_link');// エディターのマニフェストファイル
remove_action('wp_head', 'wp_shortlink_wp_head');// 短縮URLのリンク
