document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const skynwiSizePreviewImages = document.querySelectorAll(
        'input[name="skynwi_icon_size"] + label img'
    );
    const skynwiIconTypeOptions = document.querySelectorAll(
        'input[name="skynwi_icon_type"]'
    );
    const skynwiPositionTypeOptions = document.querySelectorAll(
        'input[name="skynwi_is_widget_custom_position"]'
    );
    const skynwiCustomSizeOptions = document.querySelectorAll(
        'input[name="skynwi_is_widget_custom_size"]'
    );

    /**
     * Update fixed-size preview images for the selected widget icon.
     * The saved value uses the external loader's `aioa-` format, while
     * the existing local SVG filenames still use `skaw-`.
     *
     * @param {string} skynwiIconType Selected icon type.
     */
    function skynwiUpdateIconPreview(skynwiIconType) {
        if (
            !skynwiIconType ||
            typeof skynwiAdmin === 'undefined' ||
            !skynwiAdmin.pluginUrl
        ) {
            return;
        }

        const skynwiPreviewFilename = skynwiIconType.replace(
            'aioa-icon-type-',
            'skaw-icon-type-'
        );

        skynwiSizePreviewImages.forEach(function (skynwiImage) {
            skynwiImage.src =
                skynwiAdmin.pluginUrl +
                'images/' +
                skynwiPreviewFilename +
                '.svg';
        });
    }

    const skynwiCheckedIcon = document.querySelector(
        'input[name="skynwi_icon_type"]:checked'
    );

    if (skynwiCheckedIcon) {
        skynwiUpdateIconPreview(skynwiCheckedIcon.value);
    } else if (
        typeof skynwiAdmin !== 'undefined' &&
        skynwiAdmin.defaultIconType
    ) {
        skynwiUpdateIconPreview(skynwiAdmin.defaultIconType);
    }

    skynwiIconTypeOptions.forEach(function (skynwiOption) {
        skynwiOption.addEventListener('change', function () {
            skynwiUpdateIconPreview(this.value);
        });
    });

    function skynwiTogglePositionOptions(skynwiValue) {
        const skynwiFixedPosition = document.querySelector(
            '.edit-is-widget-custom-position-0'
        );
        const skynwiCustomPosition = document.querySelector(
            '.edit-is-widget-custom-position-1'
        );

        if (!skynwiFixedPosition || !skynwiCustomPosition) {
            return;
        }

        skynwiFixedPosition.style.display =
            skynwiValue === '0' ? 'block' : 'none';
        skynwiCustomPosition.style.display =
            skynwiValue === '0' ? 'none' : 'block';
    }

    const skynwiSelectedPositionType = document.querySelector(
        'input[name="skynwi_is_widget_custom_position"]:checked'
    );

    if (skynwiSelectedPositionType) {
        skynwiTogglePositionOptions(skynwiSelectedPositionType.value);
    }

    skynwiPositionTypeOptions.forEach(function (skynwiOption) {
        skynwiOption.addEventListener('change', function () {
            skynwiTogglePositionOptions(this.value);
        });
    });

    function skynwiToggleSizeOptions(skynwiValue) {
        const skynwiFixedSize = document.querySelector(
            '.edit-is-widget-custom-size-0'
        );
        const skynwiCustomSize = document.querySelector(
            '.edit-is-widget-custom-size-1'
        );

        if (!skynwiFixedSize || !skynwiCustomSize) {
            return;
        }

        skynwiFixedSize.style.display =
            skynwiValue === '0' ? 'block' : 'none';
        skynwiCustomSize.style.display =
            skynwiValue === '0' ? 'none' : 'block';
    }

    const skynwiSelectedSizeType = document.querySelector(
        'input[name="skynwi_is_widget_custom_size"]:checked'
    );

    if (skynwiSelectedSizeType) {
        skynwiToggleSizeOptions(skynwiSelectedSizeType.value);
    }

    skynwiCustomSizeOptions.forEach(function (skynwiOption) {
        skynwiOption.addEventListener('change', function () {
            skynwiToggleSizeOptions(this.value);
        });
    });
});
