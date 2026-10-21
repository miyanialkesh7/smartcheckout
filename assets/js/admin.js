(function () {
    function ready(callback) {
        if (document.readyState !== 'loading') {
            callback();
            return;
        }

        document.addEventListener('DOMContentLoaded', callback);
    }

    ready(function () {
        var searchInput = document.getElementById('smartcheckout-field-search');
        var filterButtons = Array.prototype.slice.call(document.querySelectorAll('.smartcheckout-filter'));
        var rows = Array.prototype.slice.call(document.querySelectorAll('.smartcheckout-fields-table tbody tr'));
        var sections = Array.prototype.slice.call(document.querySelectorAll('[data-smartcheckout-section]'));
        var emptyMessage = document.querySelector('.smartcheckout-filter-empty');
        var activeFilter = 'all';

        function rowMatchesFilter(row) {
            if (activeFilter === 'modified') {
                return row.getAttribute('data-modified') === '1';
            }

            if (activeFilter === 'hidden') {
                return row.getAttribute('data-hidden') === '1';
            }

            if (activeFilter === 'protected') {
                return row.getAttribute('data-protected') === '1';
            }

            return true;
        }

        function applyFilters() {
            var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
            var visibleCount = 0;

            rows.forEach(function (row) {
                var haystack = row.getAttribute('data-search') || '';
                var matchesSearch = !query || haystack.indexOf(query) !== -1;
                var shouldShow = matchesSearch && rowMatchesFilter(row);

                row.hidden = !shouldShow;

                if (shouldShow) {
                    visibleCount++;
                }
            });

            sections.forEach(function (section) {
                var visibleRows = section.querySelectorAll('tbody tr:not([hidden])');
                section.hidden = visibleRows.length === 0;
            });

            if (emptyMessage) {
                emptyMessage.hidden = visibleCount !== 0;
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                activeFilter = button.getAttribute('data-filter') || 'all';

                filterButtons.forEach(function (item) {
                    item.classList.toggle('is-active', item === button);
                });

                applyFilters();
            });
        });

        document.querySelectorAll('.smartcheckout-toggle input').forEach(function (input) {
            input.addEventListener('change', function () {
                var label = input.closest('.smartcheckout-toggle');
                var text = label ? label.querySelector('em') : null;

                if (!text) {
                    return;
                }

                if (input.name.indexOf('[visible]') !== -1) {
                    text.textContent = input.checked ? 'Visible' : 'Hidden';
                    return;
                }

                if (input.name.indexOf('[required]') !== -1) {
                    text.textContent = input.checked ? 'Required' : 'Optional';
                }
            });
        });

        applyFilters();
    });
}());
