<?php get_header(); ?>

<main>
    <div class="wrapper">
        <div class="title">
            <h1>梅田周辺喫煙カフェ紹介</h1>
        </div>

        <div class="card_list">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <?php
                    $address = get_post_meta(get_the_ID(), 'address', true) ?: get_post_meta(get_the_ID(), '住所', true);
                    $business_hours = get_post_meta(get_the_ID(), 'business_hours', true) ?: get_post_meta(get_the_ID(), '営業時間', true);
                    $smoking = get_post_meta(get_the_ID(), 'smoking', true) ?: get_post_meta(get_the_ID(), '喫煙', true);
                    $point = get_post_meta(get_the_ID(), 'point', true) ?: get_post_meta(get_the_ID(), 'おすすめポイント', true);
                    $point_preview = $point ? wp_html_excerpt(wp_strip_all_tags($point), 72, '...') : '未設定';
                    $content = get_the_content();
                    $first_image = '';

                    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $matches)) {
                        $first_image = $matches[1];
                    }
                    ?>

                    <article>
                        <a href="<?php the_permalink(); ?>" class="card_link">
                            <div class="picture">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php elseif ($first_image) : ?>
                                    <img src="<?php echo esc_url($first_image); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </div>

                            <div class="picture_txt">
                                <p class="post_date"><?php echo esc_html(get_the_date('Y.m.d')); ?></p>
                                <h2><?php the_title(); ?></h2>

                                <?php if ($address) : ?>
                                    <p><?php echo esc_html($address); ?></p>
                                <?php endif; ?>

                                <div class="time_smoke_wrap">
                                    <h3>営業時間</h3>
                                    <div class="time_smoke">
                                        <p><?php echo esc_html($business_hours ? $business_hours : '未設定'); ?></p>
                                        <p>喫煙：<?php echo esc_html($smoking ? $smoking : '未設定'); ?></p>
                                    </div>
                                </div>

                                <div class="point">
                                    <h3>おすすめポイント</h3>
                                    <p><?php echo esc_html($point_preview); ?></p>
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p class="empty_text">まだ投稿がありません。</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>