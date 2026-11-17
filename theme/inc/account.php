<?php

if (!defined('ABSPATH')) {
    exit;
}

function retro_restoration_account_page_url(): string
{
    if (function_exists('wc_get_page_id') && wc_get_page_id('myaccount') > 0) {
        return (string) wc_get_page_permalink('myaccount');
    }

    return home_url('/my-account/');
}

function retro_restoration_account_page_template(string $template): string
{
    if (function_exists('is_account_page') && is_account_page() && basename($template) === 'index.php') {
        return get_template_directory() . '/page-templates/template-my-account.php';
    }

    return $template;
}
add_filter('template_include', 'retro_restoration_account_page_template');
