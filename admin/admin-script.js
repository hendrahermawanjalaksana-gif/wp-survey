// Admin JS for Jodoo Survey
(function ($) {
    'use strict';

    $(document).ready(function () {
        // Select all checkboxes
        $('#cb-select-all').on('change', function () {
            $('input[name="response_ids[]"]').prop('checked', $(this).is(':checked'));
        });

        // Confirm bulk delete
        $('form').on('submit', function (e) {
            const action = $(this).find('select[name="action"]').val();
            const checked = $('input[name="response_ids[]"]:checked').length;

            if (action === 'bulk_delete') {
                if (checked === 0) {
                    alert('Please select at least one response to delete.');
                    e.preventDefault();
                    return false;
                }
                if (!confirm('Are you sure you want to delete ' + checked + ' response(s)?')) {
                    e.preventDefault();
                    return false;
                }
            }
        });
    });

})(jQuery);
