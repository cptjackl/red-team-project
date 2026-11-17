<?php

if (!defined('ABSPATH')) {
    exit;
}

function retro_restoration_primary_menu_fallback($args = []): void
{
    $menu_class = !empty($args['menu_class']) ? sanitize_html_class($args['menu_class']) : 'rr-menu';
    $is_footer_menu = isset($args['theme_location']) && $args['theme_location'] === 'footer_menu';

    $featured_url = esc_url(home_url('/featured/'));
    $consoles_url = esc_url(home_url('/categories/'));
    $shop_url = esc_url(home_url('/shop/'));
    $tutorials_url = esc_url(retro_restoration_get_first_term_url('post_tag', ['tutorials', 'tutorial']));
    $reviews_url = esc_url(retro_restoration_get_first_term_url('post_tag', ['reviews', 'review']));
    $video_tag_url = esc_url(retro_restoration_get_first_term_url('post_tag', ['video', 'videos']));
    $article_tag_url = esc_url(retro_restoration_get_first_term_url('post_tag', ['article', 'articles']));

    echo '<ul class="' . esc_attr($menu_class) . '">';

    if ($is_footer_menu) {
        $account_base_url = (string) retro_restoration_account_page_url();
        $refund_policy_url = (string) home_url('/refund_returns/');
        $privacy_policy_url = function_exists('get_privacy_policy_url') ? (string) get_privacy_policy_url() : (string) home_url('/privacy-policy/');

        if (function_exists('wc_get_account_endpoint_url')) {
            $orders_url = (string) wc_get_account_endpoint_url('orders');
            $downloads_url = (string) wc_get_account_endpoint_url('downloads');
            $addresses_url = (string) wc_get_account_endpoint_url('edit-address');
            $account_details_url = (string) wc_get_account_endpoint_url('edit-account');
            $logout_url = (string) wc_get_account_endpoint_url('customer-logout');
        } else {
            $orders_url = trailingslashit($account_base_url) . 'orders/';
            $downloads_url = trailingslashit($account_base_url) . 'downloads/';
            $addresses_url = trailingslashit($account_base_url) . 'edit-address/';
            $account_details_url = trailingslashit($account_base_url) . 'edit-account/';
            $logout_url = wp_logout_url($account_base_url);
        }

        echo '<li class="menu-item"><a href="' . esc_url($account_base_url) . '">' . esc_html__('Dashboard', 'retro-restoration') . '</a></li>';
        echo '<li class="menu-item"><a href="' . esc_url($orders_url) . '">' . esc_html__('Orders', 'retro-restoration') . '</a></li>';
        echo '<li class="menu-item"><a href="' . esc_url($downloads_url) . '">' . esc_html__('Downloads', 'retro-restoration') . '</a></li>';
        echo '<li class="menu-item"><a href="' . esc_url($addresses_url) . '">' . esc_html__('Addresses', 'retro-restoration') . '</a></li>';
        echo '<li class="menu-item"><a href="' . esc_url($account_details_url) . '">' . esc_html__('Account details', 'retro-restoration') . '</a></li>';
        echo '<li class="menu-item"><a href="' . esc_url($refund_policy_url) . '">' . esc_html__('Refund policy', 'retro-restoration') . '</a></li>';
        echo '<li class="menu-item"><a href="' . esc_url($privacy_policy_url) . '">' . esc_html__('Privacy policy', 'retro-restoration') . '</a></li>';
        echo '<li class="menu-item"><a href="' . esc_url($logout_url) . '">' . esc_html__('Log out', 'retro-restoration') . '</a></li>';
        echo '</ul>';
        return;
    }

    echo '<li class="menu-item menu-item-has-children">';
    echo '<a href="' . $featured_url . '">' . esc_html__('Featured', 'retro-restoration') . '</a>';
    echo '<ul class="sub-menu">';
    echo '<li class="menu-item"><a href="' . $tutorials_url . '">' . esc_html__('Tutorials', 'retro-restoration') . '</a></li>';
    echo '<li class="menu-item"><a href="' . $reviews_url . '">' . esc_html__('Reviews', 'retro-restoration') . '</a></li>';
    echo '</ul>';
    echo '</li>';

    echo '<li class="menu-item menu-item-has-children">';
    echo '<a href="' . $consoles_url . '">' . esc_html__('Consoles', 'retro-restoration') . '</a>';
    echo '<ul class="sub-menu">';

    $default_category_id = (int) get_option('default_category');

    $parent_categories = get_categories([
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'parent'     => 0,
        'exclude'    => [$default_category_id],
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);

    if (!empty($parent_categories)) {
        foreach ($parent_categories as $parent_category) {
            $parent_link = esc_url(get_category_link($parent_category->term_id));
            $child_categories = get_categories([
                'taxonomy'   => 'category',
                'hide_empty' => false,
                'parent'     => (int) $parent_category->term_id,
                'orderby'    => 'name',
                'order'      => 'ASC',
            ]);

            if (!empty($child_categories)) {
                echo '<li class="menu-item menu-item-has-children">';
                echo '<a href="' . $parent_link . '">' . esc_html($parent_category->name) . '</a>';
                echo '<ul class="sub-menu">';
                foreach ($child_categories as $child_category) {
                    echo '<li class="menu-item"><a href="' . esc_url(get_category_link($child_category->term_id)) . '">' . esc_html($child_category->name) . '</a></li>';
                }
                echo '</ul>';
                echo '</li>';
                continue;
            }

            echo '<li class="menu-item"><a href="' . $parent_link . '">' . esc_html($parent_category->name) . '</a></li>';
        }
    } else {
        echo '<li class="menu-item"><a href="' . $consoles_url . '">' . esc_html__('Browse categories', 'retro-restoration') . '</a></li>';
    }

    echo '</ul>';
    echo '</li>';

    echo '<li class="menu-item"><a href="' . $video_tag_url . '">' . esc_html__('Videos', 'retro-restoration') . '</a></li>';
    echo '<li class="menu-item"><a href="' . $article_tag_url . '">' . esc_html__('Articles', 'retro-restoration') . '</a></li>';
    echo '<li class="menu-item"><a href="' . $shop_url . '">' . esc_html__('Shop', 'retro-restoration') . '</a></li>';
    echo '</ul>';
}

function retro_restoration_get_term_or_slug_url(string $taxonomy, string $slug): string
{
    $term = get_term_by('slug', $slug, $taxonomy);

    if ($term && !is_wp_error($term)) {
        $term_link = get_term_link($term);
        if (!is_wp_error($term_link)) {
            return (string) $term_link;
        }
    }

    if ($taxonomy === 'post_tag') {
        return (string) home_url('/tag/' . trim($slug, '/') . '/');
    }

    if ($taxonomy === 'category') {
        return (string) home_url('/category/' . trim($slug, '/') . '/');
    }

    return (string) home_url('/' . trim($slug, '/') . '/');
}

function retro_restoration_get_first_term_url(string $taxonomy, array $slugs): string
{
    foreach ($slugs as $slug) {
        $term = get_term_by('slug', (string) $slug, $taxonomy);
        if ($term && !is_wp_error($term)) {
            $term_link = get_term_link($term);
            if (!is_wp_error($term_link)) {
                return (string) $term_link;
            }
        }
    }

    $fallback_slug = !empty($slugs) ? (string) $slugs[0] : '';
    return retro_restoration_get_term_or_slug_url($taxonomy, $fallback_slug);
}
