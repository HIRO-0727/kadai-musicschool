<?php get_header(); ?>
        <main class="l-main">
            <!-- パンくずリスト -->
            <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'c-breadcrumb--ultra-tall p-result-breadcrumb')); ?>
            <div class="l-inner">
                <div class="p-result-detail">
                    <?php
                    if (have_posts()) :
                        while (have_posts()) :
                            the_post();
                            $terms = get_the_terms(get_the_ID(), 'genre');
                            $genre_name = !empty($terms) && !is_wp_error($terms) ? $terms[0]->name : '';
                    ?>
                    <!-- 卒業実績の本文 -->
                    <section class="p-result-detail__headline">
                        <div class="p-result-detail__eyecatch">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/img/00_common/no-image.png'); ?>" alt="No image">
                            <?php endif; ?>
                            <?php if ($genre_name !== '') : ?>
                                <div class="p-result-detail__caption c-label">
                                    <p><?php echo esc_html($genre_name); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-result-detail__title">
                            <h1><?php the_title(); ?></h1>
                        </div>
                        <div class="p-result-detail__date">
                            <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                        </div>
                        <div class="p-result-detail__main">
                            <dl class="p-result-detail__table">
                                <dt class="p-result-detail__category p-result-detail__category--2">名前</dt>
                                <dd class="p-result-detail__breakdown"><?php the_field('name'); ?></dd>

                                <dt class="p-result-detail__category p-result-detail__category--2">職業</dt>
                                <dd class="p-result-detail__breakdown"><?php the_field('job'); ?></dd>

                                <dt class="p-result-detail__category p-result-detail__category--2">ジャンル</dt>
                                <dd class="p-result-detail__breakdown"><?php echo esc_html($genre_name); ?></dd>

                                <dt class="p-result-detail__category p-result-detail__category--2">実績</dt>
                                <dd class="p-result-detail__breakdown"><?php the_field('achievements'); ?></dd>

                                <dt class="p-result-detail__category p-result-detail__category--2">SNS</dt>
                                <dd class="p-result-detail__breakdown"><?php the_field('sns'); ?></dd>
                            </dl>

                            <div class="p-result-detail__summary">
                                <?php the_content(); ?>
                            </div>
                        </div>

                    </section>

                    <!-- 前後の記事・関連記事 -->
                    <div class="p-result-detail__reference">
                        <?php get_template_part('template-parts/single-pagination'); ?>

                        <?php get_template_part('template-parts/related-articles'); ?>
                    </div>
                    <?php
                        endwhile;
                    endif;
                    ?>
                </div>
            </div>

            <?php get_template_part('template-parts/fix-area'); ?>
        </main>

<?php get_footer(); ?>
