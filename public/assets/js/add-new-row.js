/**
 * Global Table Row Manager
 */
var TableManager = (function () {

    function generateKey() {
        return Math.random().toString(36).substring(2, 7).toUpperCase();
    }

    function updateRowNumbers(tableId) {
        $('#' + tableId + ' tbody tr').each(function (index) {
            $(this).find('.row-number').text(index + 1);
        });
    }

    // 3. Core Cloning Logic
    function addNewRow(tableId) {
        const $table = $('#' + tableId);
        const $tbody = $table.find('tbody');
        let $lastRow = $tbody.find('tr:last');

        if ($lastRow.length === 0) {
            console.error("TableManager: No row found to clone in table #" + tableId);
            return;
        }

        // Handle Select2 destruction before cloning
        if (typeof $.fn.select2 !== 'undefined') {
            $lastRow.find('select.select2').select2('destroy');
        }

        // Clone the row
        let $newRow = $lastRow.clone();
        const newKey = generateKey();

        // Process columns
        $newRow.find('td').each(function () {
            const $td = $(this);

            // Update Name Attributes
            $td.find('.resetKeyForNew').each(function () {
                let name = $(this).attr('name');
                if (name) {
                    let start = name.indexOf('[');
                    let end = name.indexOf(']');
                    let oldKey = name.substring(start + 1, end);
                    $(this).attr('name', name.replace(oldKey, newKey));
                }
            });

            // Clear values (keep hidden IDs empty for NEW rows)
            $td.find('input:not(.notclearfornew)').val('');
            $td.find('select:not(.notclearfornew)').val('');
            $td.find('textarea').val('');
            $td.find('input[type="checkbox"]').prop('checked', false);
            
            $td.find('.is-invalid, .error').removeClass('is-invalid error');
            $td.find('.invalid-feedback').remove();
        });

        // Set the unique index
        $newRow.find('.rowIndex').val(newKey);
        
        // Append to table
        $newRow.insertAfter($lastRow);

        if (typeof $.fn.select2 !== 'undefined') {
            $table.find('select.select2').select2({ width: '100%' });
        }

        updateRowNumbers(tableId);
        return newKey;
    }

    // 4. Global Event Listeners (Delegated)
    function init() {
        // Add Row
        $(document).on('click', '.add-table-row', function (e) {
            e.preventDefault();
            let tableId = $(this).data('table') || $(this).closest('table').attr('id');
            if (tableId) addNewRow(tableId);
        });

        // Delete Row
        $(document).on('click', '.delete-table-row', function (e) {
            e.preventDefault();
            let $row = $(this).closest('tr');
            let tableId = $(this).closest('table').attr('id');
            let rowCount = $('#' + tableId + ' tbody tr').length;

            if (rowCount <= 1) {
                alert("You must have at least one row.");
                return false;
            }

            $row.remove();
            updateRowNumbers(tableId);
        });
    }

    return {
        Init: init,
        Add: addNewRow
    };
})();

// Auto-run on load
$(document).ready(function () {
    TableManager.Init();
});