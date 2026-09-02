<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Gruppo&family=Itim&family=Jura:wght@300..700&family=M+PLUS+Rounded+1c&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Zen+Old+Mincho&display=swap" rel="stylesheet">
    <title><?php bloginfo("title"); ?></title>
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/styles/ress.css'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php
    $age_state = isset($_COOKIE['ploom_age_gate']) ? sanitize_text_field(wp_unslash($_COOKIE['ploom_age_gate'])) : '';
    $show_header = !is_front_page() || $age_state === 'yes';
    if ($show_header) :
    ?>
        <header>
            <nav>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img class="logo" src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.svg'); ?>" alt="ロゴ">
                </a>
                <div class="link">
                    <?php if (is_front_page()) : ?>
                        <a href="<?php echo esc_url(home_url('/blog/')); ?>">ブログ</a>
                    <?php endif; ?>
                    <ul class="icons">
                        <li>
                            <a href="https://www.tiktok.com/@ishikbyy0k0?_r=1&_t=ZS-96LWap14W00" target="_blank">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/tiktok_icon.svg" alt="tiktok_icon">
                            </a>
                        </li>
                        <li>
                            <a href="https://x.com/sjqkln3osa1471?s=21&t=hMJlyjCzil6Gb-sLa43ZtQ/" target="_blank">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/x_icon.svg" alt="x_icon">
                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/umeda_kituen?igsh=MWJpOW9udm15dGZxdQ==" target="_blank">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/instagram_icon.svg" alt="instagram_icon">
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
    <?php endif; ?>
</body>

</html>