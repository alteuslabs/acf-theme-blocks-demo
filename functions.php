<?php

function theme_register_acf_blocks () {
    if (!function_exists('register_block_type')) {
        return;
    }

    $block_json_files = glob(get_template_directory() . '/blocks/**/block.json');

    foreach ($block_json_files as $block_json_file) {
        $block_directory = dirname($block_json_file);
        register_block_type($block_directory);
    }
}
add_action('init', 'theme_register_acf_blocks');

// Save ACF fields to theme folder
add_filter('acf/settings/save_json', function () {
    return get_template_directory() . '/acf-json';
});

// Load ACF fields from theme folder
add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
});