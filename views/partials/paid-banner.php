<?php
namespace SkynetAccessibilityWidget;

defined('ABSPATH') || exit;

/**
 * Paid plan notice with the "Dashboard" button.
 * Shown instead of the upgrade notice when is_free_widget = 0. The button
 * opens Skynet directly. The settings script replaces the regular sign-in link
 * with the automatic sign-in URL when it is available.
 */
?>
<section id="paid_plan_block" class="aioa-notice" aria-labelledby="paid-title" hidden>
  <div class="aioa-notice-body">
    <p class="aioa-tag is-success">Paid plan active</p>
    <h2 id="paid-title">All pro features are unlocked</h2>
    <p>Manage features, accessibility reports and widget analytics from your dashboard.</p>
  </div>
  <div class="aioa-notice-action">
    <a id="skynet-dashboard-link" class="aioa-btn aioa-btn-primary" href="<?php echo esc_url(AIOA_DASHBOARD_LOGIN_URL); ?>" target="_blank" rel="noopener noreferrer">
      Dashboard
      <span class="visually-hidden">(opens in a new tab)</span>
    </a>
  </div>
</section>
