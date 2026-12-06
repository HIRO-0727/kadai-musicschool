        <footer>
            <div class="l-footer p-footer">
                <div class="l-inner">
                    <div class="p-footer__contents">
                        <!-- ナビゲーション設置 -->
                        <nav class="p-footer__nav">
                            <ul class="p-footer__nav-list">
                                <li class="p-footer__nav-item">
                                    <a href="./index.html" class="p-footer__nav-link">ホーム</a>
                                </li>
                                <li class="p-footer__nav-item">
                                    <a href="./plan.html" class="p-footer__nav-link">料金</a>
                                </li>
                                <li class="p-footer__nav-item">
                                    <a href="./blog_list.html" class="p-footer__nav-link">ブログ</a>
                                </li>
                                <li class="p-footer__nav-item">
                                    <a href="./result_list.html" class="p-footer__nav-link">卒業実績</a>
                                </li>
                            </ul>
                        </nav>
                        <div class="p-footer__logo">
                            <a href="./index.html#">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/01_top/logo_footer.svg" alt="logo">
                            </a>
                        </div>
                        <!-- コピーライト -->
                        <div class="p-footer__copyright">
                            <p>
                                Copyright &copy; 0000 KITAMURA music school Inc.<br class="sp">All Rights
                            </p>
                        </div>
                    </div>
                    <!-- SNSアイコン -->
                    <ul class="p-footer__sns">
                        <li class="p-footer__sns-item">
                            <a href="https://x.com/home" class="p-footer__sns-link" target="_blank" rel="noopener noreferrer">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/01_top/icon-twitter.svg" alt="twitter">
                            </a>
                        </li>
                        <li class="p-footer__sns-item">
                            <a href="https://www.facebook.com/" class="p-footer__sns-link" target="_blank" rel="noopener noreferrer">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/01_top/icon-facebook.svg" alt="facebook">
                            </a>
                        </li>
                        <li class="p-footer__sns-item">
                            <a href="https://www.youtube.com/" class="p-footer__sns-link" target="_blank" rel="noopener noreferrer">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/01_top/icon-youtube.svg" alt="youtube">
                            </a>
                        </li>
                        <li class="p-footer__sns-item">
                            <a href="https://www.instagram.com/" class="p-footer__sns-link p-footer__sns-link--instagram" target="_blank" rel="noopener noreferrer">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/01_top/icon-instagram.svg" alt="instagram">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </footer>

    </div>

    <?php wp_footer(); ?>
</body>
</html>
