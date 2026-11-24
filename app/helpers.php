<?php
namespace SkynetAccessibilityWidget;

defined('ABSPATH') || exit;

/**
 * ---------------------------------------------------------------------------
 * All in One Accessibility - view helpers
 * ---------------------------------------------------------------------------
 * Small functions used by index.php and the templates in views/.
 */

function upgrade_url(string $domain): string
{
    $user = wp_get_current_user();
    $query = http_build_query([
        'website'    => $domain,
        'email'      => $user->user_email,
        'company'    => get_bloginfo('name', 'raw'),
        'first_name' => $user->first_name,
        'last_name'  => $user->last_name,
    ], '', '&', PHP_QUERY_RFC3986);

    return AIOA_UPGRADE_URL . '?' . $query;
}

/**
 * Element id slug: "top_left" => "top-left", "aioa-extra-small-icon" => "extra-small".
 */
function aioa_slug(string $value): string
{
    return str_replace(['aioa-', '-icon', '_'], ['', '', '-'], $value);
}
