<?php
namespace SkynetAccessibilityWidget;

defined('ABSPATH') || exit;

/**
 * Paid Features > widget behavior switches (sent as 1 / 0)
 *   widget_leave_page  Enable External Link Navigation On Widget
 *   is_sound_disabled  Disable Open Close sound on Widget
 */

// [field name, label]
$skynetaccessibility_widget_toggles = [
    ['widget_leave_page', 'Enable External Link Navigation On Widget'],
    ['is_sound_disabled', 'Disable Open Close sound on Widget'],
];
?>
<div class="aioa-pair">
  <?php foreach ($skynetaccessibility_widget_toggles as $skynetaccessibility_widget_toggle) : ?>
    <label class="aioa-card aioa-toggle-card" for="<?php echo esc_attr($skynetaccessibility_widget_toggle[0]); ?>">
      <input type="checkbox" role="switch" class="aioa-switch" id="<?php echo esc_attr($skynetaccessibility_widget_toggle[0]); ?>" name="<?php echo esc_attr($skynetaccessibility_widget_toggle[0]); ?>" value="1" />
      <span><?php echo esc_html($skynetaccessibility_widget_toggle[1]); ?></span>
    </label>
  <?php endforeach; ?>
</div>
