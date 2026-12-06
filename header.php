<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>きたむらミュージックスクール</title>
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/img/01_top/logo_pc.svg" type="image/svg+xml">
    <meta name="description" content="きたむらミュージックスクールの公式サイトです。">
    <meta name="robots" content="noindex">

    <!-- Google Fontsへの事前接続 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php wp_head(); ?>
</head>
<body>
    <div id="container" class="l-container--sticky-actions">
        <header class="l-header p-header">
            <div class="l-inner p-header__inner">
                <?php $logo_is_heading = is_front_page() || is_search(); ?>
                <?php if ($logo_is_heading) : ?>
                <h1 class="p-header__logo">
                <?php else : ?>
                <div class="p-header__logo">
                <?php endif; ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="p-header__logo-link">
                        <span class="p-header__logo-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/01_top/logo_pc.svg" alt="ロゴ" aria-hidden="true">
                        </span>
                        <span class="p-header__logo-name">
                            <span class="p-header__logo-upper">
                                きたむら
                            </span>
                            <span class="p-header__logo-lower">
                                ミュージックスクール
                            </span>
                        </span>
                    </a>
                <?php if ($logo_is_heading) : ?>
                </h1>
                <?php else : ?>
                </div>
                <?php endif; ?>
                <button type="button" class="p-header__hamburger sp" aria-label="メニュー" aria-expanded="false">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </button>
                <nav class="l-header__nav p-header__nav">
                    <ul>
                        <li class="p-header__nav-item">
                            <a href="./plan.html">料金</a>
                        </li>
                        <li class="p-header__nav-item">
                            <a href="./blog_list.html">ブログ</a>
                        </li>
                        <li class="p-header__nav-item">
                            <a href="./result_list.html">卒業実績</a>
                        </li>
                        <li class="p-header__nav-item p-header__nav-item--contact">
                            <a href="./contact.html">お問い合わせ</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </header>
