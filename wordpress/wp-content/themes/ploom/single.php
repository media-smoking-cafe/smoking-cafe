<?php get_header(); ?>
<?php
$posts_page_id = (int) get_option('page_for_posts');
$blog_url = $posts_page_id ? get_permalink($posts_page_id) : home_url('/blog/');
?>

<main>
    <div class="wrapper">
        <div class="title">
            <h1>梅田周辺喫煙カフェ紹介</h1>
        </div>

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <?php
                $point = get_post_meta(get_the_ID(), 'point', true) ?: get_post_meta(get_the_ID(), 'おすすめポイント', true);
                $address = get_post_meta(get_the_ID(), 'address', true) ?: get_post_meta(get_the_ID(), '住所', true);
                $business_hours = get_post_meta(get_the_ID(), 'business_hours', true) ?: get_post_meta(get_the_ID(), '営業時間', true);
                $smoking = get_post_meta(get_the_ID(), 'smoking', true) ?: get_post_meta(get_the_ID(), '喫煙', true);
                $access = get_post_meta(get_the_ID(), 'access', true) ?: get_post_meta(get_the_ID(), 'アクセス', true);
                $caution = get_post_meta(get_the_ID(), 'caution', true) ?: get_post_meta(get_the_ID(), '注意点', true);
                $content = get_the_content();
                $images = array();

                if (has_post_thumbnail()) {
                    $images[] = array(
                        'src' => get_the_post_thumbnail_url(get_the_ID(), 'large'),
                        'alt' => get_the_title(),
                    );
                }

                if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches)) {
                    foreach ($matches[1] as $image_src) {
                        $images[] = array(
                            'src' => $image_src,
                            'alt' => get_the_title(),
                        );
                    }
                }

                $unique_images = array();
                $image_urls = array();

                foreach ($images as $image) {
                    if ($image['src'] && !in_array($image['src'], $image_urls, true)) {
                        $unique_images[] = $image;
                        $image_urls[] = $image['src'];
                    }
                }
                ?>

                <div class="wrap">
                    <div class="picture_slider_wrap">
                        <?php if (count($unique_images) > 1) : ?>
                            <button class="slider_button slider_button_prev" type="button" aria-label="前の写真へ">
                                <span aria-hidden="true">&lsaquo;</span>
                            </button>
                        <?php endif; ?>

                        <div class="picture_slider" aria-label="店舗写真">
                            <?php if ($unique_images) : ?>
                                <?php foreach ($unique_images as $index => $image) : ?>
                                    <div class="picture" id="picture-<?php echo esc_attr($index + 1); ?>">
                                        <img src="<?php echo esc_url($image['src']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="picture"></div>
                            <?php endif; ?>
                        </div>

                        <?php if (count($unique_images) > 1) : ?>
                            <button class="slider_button slider_button_next" type="button" aria-label="次の写真へ">
                                <span aria-hidden="true">&rsaquo;</span>
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php if (count($unique_images) > 1) : ?>
                        <div class="picture_dots" aria-label="写真の枚数">
                            <?php foreach ($unique_images as $index => $image) : ?>
                                <a href="#picture-<?php echo esc_attr($index + 1); ?>" aria-label="<?php echo esc_attr($index + 1); ?>枚目の写真"></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="cafe_name content">
                        <h2><?php the_title(); ?></h2>
                        <div class="content_txt">
                            <h3>おすすめポイント</h3>
                            <p><?php echo nl2br(esc_html($point ? $point : '未設定')); ?></p>
                        </div>
                    </div>
                    <div class="border"></div>
                    <div class="access content">
                        <h2>アクセス</h2>
                        <div class="content_txt">
                            <h3>住所</h3>
                            <p><?php echo esc_html($address ? $address : '未設定'); ?></p>
                            <div class="time_smoke_wrap">
                                <h3>営業時間</h3>
                                <div class="time_smoke">
                                    <p><?php echo esc_html($business_hours ? $business_hours : '未設定'); ?></p>
                                    <p>喫煙：<?php echo esc_html($smoking ? $smoking : '未設定'); ?></p>
                                </div>
                            </div>
                            <p><?php echo nl2br(esc_html($access ? $access : '未設定')); ?></p>
                        </div>
                    </div>
                    <div class="border"></div>
                    <div class="points_to_note content">
                        <h2>注意点</h2>
                        <div class="content_txt">
                            <p><?php echo nl2br(esc_html($caution ? $caution : '未設定')); ?></p>
                        </div>
                    </div>
                </div>
        <?php endwhile;
        endif; ?>
        <a class="back_txt" href="<?php echo esc_url($blog_url); ?>">
            戻る
        </a>
    </div>
</main>

<?php get_footer(); ?>