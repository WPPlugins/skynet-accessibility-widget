(function (AIOA) {
  'use strict';

  const form = AIOA.util.$('#widget-form');
  const fields = Array.from(form.querySelectorAll('input, select'));

  function active(field) {
    if (field.disabled || (field.closest('#panel-paid') && !AIOA.state.isPaid)) {
      return false;
    }
    // Tabs may be hidden while their settings still need validation.
    for (let parent = field.parentElement; parent && parent !== form; parent = parent.parentElement) {
      if (parent.hidden && !parent.classList.contains('aioa-tabpanel')) {
        return false;
      }
    }
    return true;
  }

  function message(field) {
    if (!active(field)) {
      return '';
    }
    if (field.type === 'number') {
      const value = field.value.trim();
      if (!/^\d+$/.test(value) || !Number.isSafeInteger(Number(value)) ||
          Number(value) < Number(field.min) || Number(value) > Number(field.max)) {
        return field.id === 'widget_icon_size_custom'
          ? 'Enter an exact icon size from 20 to 150 px.'
          : 'Enter a horizontal and a vertical position from 0 to 250 px.';
      }
    }
    if (field.tagName === 'SELECT' && !Array.from(field.options).some(option => option.value === field.value && !option.disabled)) {
      return 'Select a direction.';
    }
    if (field.type === 'radio' && !AIOA.util.checkedValue(field.name)) {
      return 'Select an option.';
    }
    if (field.id === 'colorcode' && !AIOA.util.parseHex(field.value)) {
      return 'Enter a valid hex color, for example 420083.';
    }
    if (field.type === 'url' && field.value.trim()) {
      try {
        const url = new URL(field.value.includes('://') ? field.value.trim() : 'https://' + field.value.trim());
        if (!['http:', 'https:'].includes(url.protocol) || !url.hostname.includes('.') || /\s/.test(field.value)) {
          return 'Enter a valid http:// or https:// website link.';
        }
      } catch (error) {
        return 'Enter a valid http:// or https:// website link.';
      }
    }
    return '';
  }

  function check(field) {
    const text = message(field);
    const rangeHints = {
      custom_position_x_value: 'pos-range-hint',
      custom_position_y_value: 'pos-range-hint',
      mobile_x_value: 'mobile-range-hint',
      mobile_y_value: 'mobile-range-hint',
      widget_icon_size_custom: 'size-range-hint'
    };
    const hintId = rangeHints[field.id];
    const hint = hintId ? AIOA.root.querySelector('#' + hintId) : null;
    const errorText = hint
      ? fields.filter(item => rangeHints[item.id] === hintId).map(message).find(Boolean) || ''
      : text;
    const existing = AIOA.root.querySelector('#' + field.id + '-error');
    const id = hint ? hintId + '-validation' : existing ? existing.id : field.id + '-validation';
    let error = AIOA.root.querySelector('#' + id);
    if (!error && errorText) {
      error = document.createElement('p');
      error.id = id;
      error.className = 'aioa-error';
      error.setAttribute('aria-live', 'polite');
      const container = hint || field.closest('.aioa-affix') || field;
      container.insertAdjacentElement('afterend', error);
    }
    if (error) {
      error.textContent = errorText;
      error.hidden = !errorText;
      const descriptions = new Set((field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
      descriptions.add(id);
      field.setAttribute('aria-describedby', Array.from(descriptions).join(' '));
    }
    const affix = field.closest('.aioa-affix');
    if (affix) {
      affix.classList.toggle('is-invalid', !!text);
    }
    field.setAttribute('aria-invalid', text ? 'true' : 'false');
    return !text;
  }

  form.addEventListener('input', event => {
    if (fields.includes(event.target)) {
      check(event.target);
    }
  });
  form.addEventListener('change', () => fields.forEach(check));
  form.addEventListener('focusout', event => {
    if (fields.includes(event.target)) {
      check(event.target);
    }
  });

  AIOA.validation = {
    validate() {
      const invalid = fields.filter(field => !check(field));
      if (!invalid.length) {
        return true;
      }
      const first = invalid[0];
      const panel = first.closest('[role="tabpanel"]');
      if (panel) {
        AIOA.tabs.select(panel.id.replace('panel-', ''));
      }
      first.focus();
      return false;
    }
  };
})(window.SkynetAccessibilityWidget);
