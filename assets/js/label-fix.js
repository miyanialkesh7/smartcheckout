jQuery(function($) {
    function selectorSafe(value) {
        if ($.escapeSelector) {
            return $.escapeSelector(value);
        }

        return value.replace(/([ #;?%&,.+*~\':"!^$[\]()=>|\/@])/g, '\\$1');
    }

    function isRequired(value) {
        return value === true || value === 1 || value === '1';
    }

    function overrideLabels() {
        if (typeof SmartCheckoutLabels === 'undefined' || !SmartCheckoutLabels.fields) {
            return;
        }

        const fields = SmartCheckoutLabels.fields;

        for (const key in fields) {
            if (!Object.prototype.hasOwnProperty.call(fields, key)) {
                continue;
            }

            const field = fields[key] || {};
            const label = $('label[for="' + selectorSafe(key) + '"]');

            if (!label.length || !field.label) {
                continue;
            }

            label.empty().text(field.label);

            if (isRequired(field.required)) {
                label.append(' ').append($('<abbr />', {
                    class: 'required',
                    title: 'required',
                    text: '*'
                }));
            } else {
                label.append(' ').append($('<span />', {
                    class: 'optional',
                    text: '(optional)'
                }));
            }
        }
    }

    overrideLabels();
    $(document.body).on('updated_checkout country_to_state_changed', overrideLabels);
    setTimeout(overrideLabels, 300);
});
