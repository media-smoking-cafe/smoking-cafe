<?php
// CSS・JS読み込み
function ploom_files()
{

    // TOPページ（index.php）
    if (is_front_page()) {
        if (file_exists(get_template_directory() . '/styles/index.css')) {
            wp_enqueue_style(
                'index-style',
                get_template_directory_uri() . '/styles/index.css',
                array(),
                filemtime(get_template_directory() . '/styles/index.css'),
                'all'
            );
        }

        if (file_exists(get_template_directory() . '/js/index.js')) {
            wp_enqueue_script(
                'index-js',
                get_template_directory_uri() . '/js/index.js',
                array(),
                filemtime(get_template_directory() . '/js/index.js'),
                true
            );
        }
    }

    // ブログ一覧ページ（blog.php）
    if (is_home()) {
        if (file_exists(get_template_directory() . '/styles/home.css')) {
            wp_enqueue_style(
                'home-style',
                get_template_directory_uri() . '/styles/home.css',
                array(),
                filemtime(get_template_directory() . '/styles/home.css'),
                'all'
            );
        }
    }

    // 記事詳細ページ（single.php）
    if (is_single()) {
        if (file_exists(get_template_directory() . '/styles/single.css')) {
            wp_enqueue_style(
                'single-style',
                get_template_directory_uri() . '/styles/single.css',
                array(),
                filemtime(get_template_directory() . '/styles/single.css'),
                'all'
            );
        }

        if (file_exists(get_template_directory() . '/js/single.js')) {
            wp_enqueue_script(
                'single-js',
                get_template_directory_uri() . '/js/single.js',
                array(),
                filemtime(get_template_directory() . '/js/single.js'),
                true
            );
        }
    }

    // ヘッダーCSS
    if (file_exists(get_template_directory() . '/styles/header.css')) {
        wp_enqueue_style(
            'header-style',
            get_template_directory_uri() . '/styles/header.css',
            array(),
            filemtime(get_template_directory() . '/styles/header.css'),
            'all'
        );
    }


    // フッターCSS
    if (file_exists(get_template_directory() . '/styles/footer.css')) {
        wp_enqueue_style(
            'footer-style',
            get_template_directory_uri() . '/styles/footer.css',
            array(),
            filemtime(get_template_directory() . '/styles/footer.css'),
            'all'
        );
    }

    if (file_exists(get_template_directory() . '/styles/attention.css')) {
        wp_enqueue_style(
            'attention',
            get_template_directory_uri() . '/styles/attention.css',
            array(),
            filemtime(get_template_directory() . '/styles/attention.css'),
            'all'
        );
    }

    if (file_exists(get_template_directory() . '/js/attention.js')) {
        wp_enqueue_script(
            'attention-js',
            get_template_directory_uri() . '/js/attention.js',
            array(),
            filemtime(get_template_directory() . '/js/attention.js'),
            true
        );
    }
}

function register_smoking_area_post_type()
{
    register_post_type('smoking_area', [
        'label'        => '喫煙所',
        'labels'       => [
            'name'          => '喫煙所',
            'singular_name' => '喫煙所',
            'add_new_item'  => '喫煙所を追加',
            'edit_item'     => '喫煙所を編集',
        ],
        'public'       => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'rest_base'    => 'smoking_area',
        'supports'     => ['title', 'custom-fields'],
        'menu_icon'    => 'dashicons-location',
    ]);
}
add_action('init', 'register_smoking_area_post_type');

function add_acf_fields_to_rest_api()
{
    register_rest_field('smoking_area', 'acf', [
        'get_callback' => function ($post) {
            return get_fields($post['id']);
        },
        'schema' => null,
    ]);
}
add_action('rest_api_init', 'add_acf_fields_to_rest_api');

// 実行
add_action('wp_enqueue_scripts', 'ploom_files');

// テーマサポート
add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('menus');
add_theme_support('custom-logo');
