<?php
if (isset($_GET['age_gate'])) {
    $age_gate_value = sanitize_text_field(wp_unslash($_GET['age_gate']));
    if (in_array($age_gate_value, ['yes', 'no'], true)) {
        setcookie('ploom_age_gate', $age_gate_value, time() + 60 * 60 * 24 * 30, '/');
        $_COOKIE['ploom_age_gate'] = $age_gate_value;
    }
}

$age_state = isset($_COOKIE['ploom_age_gate']) ? sanitize_text_field(wp_unslash($_COOKIE['ploom_age_gate'])) : '';
$show_attention = ($age_state !== 'yes');

if ($age_state === 'yes') {
    include locate_template('index.php');
    return;
}

get_header();
include locate_template('attention.php');
get_footer();
