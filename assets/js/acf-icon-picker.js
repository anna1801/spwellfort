/**
 * ACF Icon Picker admin fixes
 *
 * 1. Scope the picker to its own field. ACF (6.6) binds a click handler to every .acf-tab-button on the page and
 *    syncs fields through a "<field name>/type_and_value_change" action, which every repeater row shares.
 *    So one tab click re-rendered every picker, and selecting / loading an icon in one row hid the Media Library
 *    preview (and cleared the URL) in all the other rows.
 * 2. "Remove icon" button (ACF has no way to clear a selected icon), shown only while an icon is selected.
 *
 * Both rely on ACF's icon picker internals. If an ACF update renames them, the patch is skipped and ACF's default
 * picker is used, rather than breaking the field.
 */
(function ($) {
    if (typeof acf === 'undefined') {
        return;
    }

    var IconPicker = typeof acf.getFieldType === 'function' ? acf.getFieldType('icon_picker') : null;
    var required = [
        '$typeInput', '$valueInput', 'getIconsList', 'renderIconHTML', 'scrollToSelectedIcon',
        'alignIconListTabsToCurrentValue', 'alignMediaLibraryTabToCurrentValue', 'alignUrlTabToCurrentValue'
    ];
    var compatible = !!IconPicker && required.every(function (method) {
        return typeof IconPicker.prototype[method] === 'function';
    });

    if (compatible) {
        var proto = IconPicker.prototype;

        proto.events = $.extend({}, proto.events, {
            'click .acf-tab-button': 'onTabClick'
        });

        proto.initialize = function () {
            var typeAndValue = {
                type: this.$typeInput().val(),
                value: this.$valueInput().val()
            };

            this.set('typeAndValue', typeAndValue);
            acf.doAction(this.get('name') + '/type_and_value_change', typeAndValue, this);
            this.initializeIconLists(typeAndValue);
            this.alignMediaLibraryTabToCurrentValue(typeAndValue);
        };

        // ACF's own listeners are on the shared action name; align this field directly instead
        proto.addActions = function () {};

        // ACF rebuilt every icon list (~340 Dashicons + theme icons) on each tab click. Render a list once, when its
        // tab is first opened (or it holds the selected icon), and keep it after that
        proto.initializeIconLists = function (typeAndValue) {
            var activeTab = this.$('.acf-tab-wrap li.active .acf-tab-button').data('unique-tab-key');

            if (typeAndValue.type) {
                this.renderTabList(typeAndValue.type);
            }
            this.renderTabList(activeTab || this.$('.acf-icon-list').first().data('parent-tab'));
            this.scrollToSelectedIcon();
        };

        // Without a tab name (e.g. ACF changed its tab markup) every list not yet rendered is rendered
        proto.renderTabList = function (tab) {
            var field = this;

            this.$('.acf-icon-list').each(function () {
                var $list = $(this);
                var listTab = $list.data('parent-tab');

                if ((tab && listTab !== tab) || $list.data('spwfRendered')) {
                    return;
                }

                field.set(listTab, field.getIconsList(listTab) || []);
                field.renderIconList($list);
                $list.data('spwfRendered', true);
            });
        };

        proto.onTabClick = function (e, $button) {
            this.renderTabList($button.data('unique-tab-key'));
            this.scrollToSelectedIcon();
        };

        // One DOM write per list instead of one append per icon; also keeps the selected icon marked after a search
        proto.renderIconList = function ($list) {
            var tab = $list.data('parent-tab');
            var typeAndValue = this.get('typeAndValue') || {};
            var html = $.map(this.get(tab) || [], this.renderIconHTML.bind(this, tab)).join('');

            $list.html(html);

            if (typeAndValue.type === tab && typeAndValue.value) {
                this.set('selectedIcon', typeAndValue.value);
                $list.find('.acf-icon-picker-list-icon').filter(function () {
                    return $(this).attr('data-icon') === String(typeAndValue.value);
                }).addClass('active').find('input').prop('checked', true);
            }
        };

        proto.updateTypeAndValue = function (type, value) {
            var typeAndValue = { type: type, value: value };

            acf.val(this.$typeInput(), type);
            acf.val(this.$valueInput(), value);
            this.set('typeAndValue', typeAndValue);

            this.alignIconListTabsToCurrentValue(typeAndValue);
            this.alignMediaLibraryTabToCurrentValue(typeAndValue);
            this.alignUrlTabToCurrentValue(typeAndValue);

            acf.doAction(this.get('name') + '/type_and_value_change', typeAndValue, this);
        };
    }

    acf.addAction('new_field/type=icon_picker', function (field) {
        if (!compatible) {
            return;
        }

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
            field.$('.acf-icon-picker-list-icon input').prop('checked', false);
        });

        // acf.val() triggers "change" on the hidden input whenever the value changes
        field.$valueInput().on('change', toggle);
        toggle();
    });
})(jQuery);
