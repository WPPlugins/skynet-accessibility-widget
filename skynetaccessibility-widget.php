<?php
/**
 * Plugin Name: SkynetAccessibility Widget
 * Description: Configure and display the Skynet Technologies accessibility widget on your WordPress site.
 * Version: 1.4
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: skynetaccessibility-widget
 */

namespace SkynetAccessibilityWidget;

defined('ABSPATH') || exit;

const SLUG = 'skynetaccessibility-widget';
const VERSION = '1.4';
const CAPABILITY = 'manage_options';
const ENABLED_OPTION = 'skynetaccessibility_widget_enabled';
const READY_DOMAIN_OPTION = 'skynetaccessibility_widget_ready_domain';

function domain(): string
{
    return strtolower(rtrim((string) wp_parse_url(home_url(), PHP_URL_HOST), '.'));
}

add_action('admin_menu', static function () {
    $screen = add_menu_page(
        'SkynetAccessibility Widget',
        'SkynetAccessibility Widget',
        CAPABILITY,
        SLUG,
        __NAMESPACE__ . '\\settings_page',
        'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAyNi4wLjMsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjxzdmcgdmVyc2lvbj0iMS4xIiBpZD0iTGF5ZXJfMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgeD0iMHB4IiB5PSIwcHgiDQoJIHZpZXdCb3g9IjAgMCAxNiAxNiIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMTYgMTY7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4NCjxzdHlsZSB0eXBlPSJ0ZXh0L2NzcyI+DQoJLnN0MHtmaWxsOiM5Q0EyQTc7fQ0KPC9zdHlsZT4NCjxnPg0KCTxwYXRoIGNsYXNzPSJzdDAiIGQ9Ik04LDNDNS4zLDMsMyw1LjIsMyw4czIuMiw1LDUsNXM1LTIuMiw1LTVTMTAuNywzLDgsM3ogTTgsNC4xYzAuNSwwLDAuOCwwLjQsMC44LDAuOFM4LjUsNS44LDgsNS44DQoJCVM3LjIsNS40LDcuMiw1QzcuMiw0LjUsNy41LDQuMSw4LDQuMXogTTEwLjYsNi41TDguNyw3LjFjLTAuMSwwLTAuMiwwLjEtMC4yLDAuMmMwLDAuMywwLDEsMC4xLDEuMmMwLjIsMC43LDEsMi42LDEsMi42DQoJCWMwLjEsMC4yLDAsMC41LTAuMiwwLjZjLTAuMSwwLTAuMSwwLTAuMiwwYy0wLjIsMC0wLjMtMC4xLTAuNC0wLjNMOCw5LjdsLTAuOSwxLjhjLTAuMSwwLjItMC4yLDAuMy0wLjQsMC4zYy0wLjEsMC0wLjEsMC0wLjIsMA0KCQljLTAuMi0wLjEtMC4zLTAuNC0wLjItMC42YzAsMCwwLjgtMS45LDEtMi42YzAuMS0wLjIsMC4xLTAuOSwwLjEtMS4yYzAtMC4xLTAuMS0wLjItMC4yLTAuMkw1LjQsNi41QzUuMiw2LjUsNSw2LjIsNS4xLDYNCgkJczAuMy0wLjMsMC42LTAuM2MwLDAsMS43LDAuNSwyLjMsMC41czIuMy0wLjYsMi4zLTAuNmMwLjItMC4xLDAuNSwwLjEsMC41LDAuM0MxMC45LDYuMiwxMC44LDYuNSwxMC42LDYuNXoiLz4NCgk8cGF0aCBjbGFzcz0ic3QwIiBkPSJNOCwwQzMuNiwwLDAsMy42LDAsOHMzLjYsOCw4LDhzOC0zLjYsOC04UzEyLjQsMCw4LDB6IE04LDE0Yy0zLjMsMC02LTIuNy02LTZzMi43LTYsNi02czYsMi43LDYsNg0KCQlTMTEuMywxNCw4LDE0eiIvPg0KPC9nPg0KPC9zdmc+DQo=',
        100
    );
    if ($screen) {
        add_action('admin_enqueue_scripts', static function ($hook) use ($screen) {
            if ($hook === $screen && get_option(ENABLED_OPTION)) {
                enqueue_settings_assets();
            }
        });
    }
});

function enqueue_settings_assets(): void
{
    require_once __DIR__ . '/app/config.php';

    $styles = ['tokens', 'base', 'components', 'banners', 'settings', 'tabs', 'paid', 'score', 'responsive'];
    $previous = [];
    foreach ($styles as $style) {
        $handle = SLUG . '-' . $style;
        wp_enqueue_style($handle, plugins_url('assets/css/' . $style . '.css', __FILE__), $previous, VERSION);
        $previous = [$handle];
    }

    $scripts = ['core', 'ui', 'tabs', 'plan', 'validation', 'paid-features', 'score', 'settings-form', 'save', 'app'];
    $previous = [];
    foreach ($scripts as $script) {
        $handle = SLUG . '-' . $script;
        wp_enqueue_script($handle, plugins_url('assets/js/' . $script . '.js', __FILE__), $previous, VERSION, true);
        $previous = [$handle];
    }

    $config = [
        'domain'       => domain(),
        'iconBase'     => plugins_url('assets/images/icons/', __FILE__),
        'defaultColor' => AIOA_DEFAULT_COLOR,
        'routeUrl'     => admin_url('admin-ajax.php'),
        'nonce'        => wp_create_nonce('skynetaccessibility_widget'),
        'geoApiUrl'    => AIOA_GEO_API,
    ];
    wp_add_inline_script(SLUG . '-core', 'window.SkynetAccessibilityWidgetConfig = ' . wp_json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';', 'before');
}

function settings_page(): void
{
    if (!current_user_can(CAPABILITY)) {
        wp_die('You do not have permission to manage the widget.', '', ['response' => 403]);
    }

    $enabled = (bool) get_option(ENABLED_OPTION);
    ?>
    <div class="wrap">
        <h1>SkynetAccessibility Widget</h1>
        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
            <input type="hidden" name="action" value="skynetaccessibility_widget_toggle">
            <input type="hidden" name="enable" value="<?php echo $enabled ? '0' : '1'; ?>">
            <?php wp_nonce_field('skynetaccessibility_widget_toggle'); ?>
            <?php if (!$enabled) : ?>
                <p>Enabling the widget connects this site to Skynet Technologies. For a new registration, Skynet receives the site domain and your WordPress display name and email address. The setup also uses ipapi.co to determine whether your browser is in the EU.</p>
                <p>After setup, visitors’ browsers connect to Skynet to load the widget. See the <a href="https://www.skynettechnologies.com/privacy-policy">Skynet privacy policy</a> and <a href="https://ipapi.co/terms/">ipapi.co terms</a>.</p>
            <?php endif; ?>
            <?php submit_button($enabled ? 'Disable widget' : 'Enable widget', $enabled ? 'secondary' : 'primary', 'skynetaccessibility_widget_toggle'); ?>
        </form>
        <?php if ($enabled) : ?>
            <?php
            require_once __DIR__ . '/app/config.php';
            require_once __DIR__ . '/app/helpers.php';
            require __DIR__ . '/views/layout.php';
            ?>
        <?php endif; ?>
    </div>
    <?php
}

add_action('admin_post_skynetaccessibility_widget_toggle', static function () {
    if (!current_user_can(CAPABILITY)) {
        wp_die('You do not have permission to manage the widget.', '', ['response' => 403]);
    }
    $method = sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'] ?? ''));
    if ($method !== 'POST') {
        wp_die('Method not allowed.', '', ['response' => 405]);
    }
    check_admin_referer('skynetaccessibility_widget_toggle');
    $enable = sanitize_text_field(wp_unslash($_POST['enable'] ?? ''));
    update_option(ENABLED_OPTION, $enable === '1' ? 1 : 0);
    wp_safe_redirect(admin_url('admin.php?page=' . SLUG));
    exit;
});

add_action('wp_ajax_skynetaccessibility_widget', static function () {
    if (!current_user_can(CAPABILITY) || !get_option(ENABLED_OPTION)) {
        wp_send_json(['error' => 'Widget settings are unavailable.'], 403);
    }
    $method = sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'] ?? ''));
    if ($method !== 'POST') {
        wp_send_json(['error' => 'Method not allowed.'], 405);
    }
    check_ajax_referer('skynetaccessibility_widget', 'nonce');

    require_once __DIR__ . '/app/SkynetWidget.php';

    $request = ['url' => domain()];
    if ($request['url'] === 'localhost' || !SkynetWidget::isValidDomain($request['url'])) {
        wp_send_json(['error' => 'Set a valid website domain in WordPress before setting up the widget.']);
    }

    $operation = isset($_POST['operation']) ? sanitize_text_field(wp_unslash($_POST['operation'])) : '';
    switch ($operation) {
        case 'fetchWidgetSettings':
            $response = SkynetWidget::fetchWidgetSettings($request);
            break;
        case 'registerDomain':
            $user = wp_get_current_user();
            $request['username'] = $user->display_name;
            $request['email'] = $user->user_email;
            $no_required_eu = sanitize_text_field(wp_unslash($_POST['no_required_eu'] ?? ''));
            $request['no_required_eu'] = $no_required_eu === '0' ? '0' : '1';
            $response = SkynetWidget::registerDomain($request);
            break;
        case 'getDashboardLink':
            wp_send_json(json_decode(SkynetWidget::getDashboardLink($request), true));
            break;
        case 'fetchScanDetails':
            wp_send_json(json_decode(SkynetWidget::getScanDetails($request), true));
            break;
        case 'saveWidgetSettings':
            $status = SkynetWidget::saveWidgetSettings($request['url'], wp_unslash($_POST));
            wp_send_json(['saved' => $status], $status ? 200 : 502);
            break;
        default:
            wp_send_json(['error' => 'Unknown action.'], 400);
    }

    $settings = json_decode($response, true);
    if (is_array($settings) && $settings && empty($settings['error']) && empty($settings['not_registered'])) {
        update_option(READY_DOMAIN_OPTION, $request['url']);
    }
    wp_send_json($settings);
});

add_action('wp_enqueue_scripts', static function () {
    if (!get_option(ENABLED_OPTION) || get_option(READY_DOMAIN_OPTION) !== domain()) {
        return;
    }

    wp_enqueue_script(
        SLUG . '-public',
        'https://www.skynettechnologies.com/accessibility/js/all-in-one-accessibility-js-widget-minify.js?colorcode=%23420083&token=&position=bottom_right',
        [],
        VERSION,
        true
    );
});

add_filter('wp_script_attributes', static function (array $attributes): array {
    if (($attributes['id'] ?? '') === SLUG . '-public-js') {
        $attributes['id'] = 'aioa-adawidget';
        $attributes['defer'] = true;
    }
    return $attributes;
});
