<?php
namespace SkynetAccessibilityWidget;

defined('ABSPATH') || exit;

$skynetaccessibility_widget_icon_base = plugins_url('assets/images/icons/', dirname(__DIR__) . '/skynetaccessibility-widget.php');
$skynetaccessibility_widget_upgrade_url = upgrade_url(domain());
?>
<div id="skynetaccessibility-settings">
  <div class="aioa-page">

    <?php require __DIR__ . '/partials/header.php'; ?>

    <div>
      <?php require __DIR__ . '/partials/status.php'; ?>

      <!-- Settings (shown once loading has finished) -->
      <div id="settings_block" hidden>
        <?php require __DIR__ . '/partials/upgrade-banner.php'; ?>
        <?php require __DIR__ . '/partials/paid-banner.php'; ?>
        <?php require __DIR__ . '/partials/site-strip.php'; ?>
        <?php require __DIR__ . '/partials/settings-form.php'; ?>
      </div>
    </div>
  </div>

  <!-- Toast notifications (assets/js/ui.js) -->
  <div class="aioa-toasts" id="toasts" aria-live="polite"></div>

</div>
