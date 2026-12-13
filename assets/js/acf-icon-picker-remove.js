/**
 * "Remove icon" button for the ACF Icon Picker (ACF has no way to clear a selected icon)
 * Clears the field to an empty value; shown only while an icon is selected.
 */
(function ($) {
    if (typeof acf === 'undefined') {
        return;
    }

    acf.addAction('new_field/type=icon_picker', function (field) {
        var $picker = field.$('.acf-icon-picker').first();
        var $button = $('<button type="button" class="button-link button-link-delete spwf-icon-remove">Remove icon</button>');

        // Duplicated repeater / flexible rows copy the button without its handler, so start fresh
        $picker.children('.spwf-icon-remove').remove();
        $picker.append($button);

        var toggle = function () {
            $button.toggle(!!field.$valueInput().val());
        };

        $button.on('click', function (e) {
            e.preventDefault();

            field.updateTypeAndValue('', '');
            field.set('selectedIcon', false);
            field.$('.acf-icon-picker-list-icon').removeClass('active').find('input').prop('checked', false);
            field.$('.acf-icon-picker-media-library-preview').hide();
            field.$('.acf-icon_url').val('');

            toggle();
        });

        acf.addAction(field.get('name') + '/type_and_value_change', toggle);
        toggle();
    });
})(jQuery);
