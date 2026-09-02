<?php
$age_state = isset($_COOKIE['ploom_age_gate']) ? sanitize_text_field(wp_unslash($_COOKIE['ploom_age_gate'])) : '';

// if ($age_state === 'no') {
//     echo '<div class="age-gate-message"><p>20歳未満の方はご利用いただけません。</p></div>';
// }
?>

<main>
    <div class="head">
        <div class="title">
            <img class="logo" src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.svg'); ?>" alt="ロゴ">
            <h1>梅田周辺喫煙カフェ紹介</h1>
        </div>
        <div id="head-content">
            <h2>喫煙ポータルサイトへようこそ</h2>
            <p>安心安全にご利用いただける喫煙サイトです。</p>
        </div>
    </div>

    <div class="text" id="text-content">
        <p>
            これから先は、喫煙の内容を含むサイトになります。<br>
            20歳未満の方のアクセスは固くお断りします。
        </p>
        <p>あなたは20歳以上ですか？</p>
        <div class="button">
            <a href="<?php echo esc_url(home_url('/?age_gate=yes')); ?>">はい</a>
            <a href="#" id="back-button">いいえ</a>
        </div>
    </div>
</main>