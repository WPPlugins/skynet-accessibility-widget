<?php
namespace SkynetAccessibilityWidget;

defined('ABSPATH') || exit;

/**
 * Page header with the widget logo and title.
 */
?>
<header class="aioa-header">
  <div class="aioa-brand">
    <svg class="aioa-logo" viewBox="0 0 81.296 81.296" aria-hidden="true" focusable="false">
      <circle class="aioa-logo-circle" cx="40.648" cy="40.648" r="40.648" />
      <path fill="#fff" transform="translate(6.249 6.244)" d="<?php echo esc_attr(AIOA_LOGO_PATH); ?>" />
    </svg>
    <div>
      <h2>SkynetAccessibility Widget</h2>
      <p>Powered by Skynet Technologies</p>
    </div>
  </div>
</header>
