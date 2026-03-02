$(document).ready(function() {
    const initDataTables = () => {
        const buttonTables = $('.datatable-buttons');
        const basicTables = $('.datatable-basic');

        buttonTables.each(function() {
            if ($.fn.DataTable.isDataTable(this)) {
                $(this).DataTable().destroy();
            }

            $(this).DataTable({
                dom: 'Bfrtip',
                responsive: true,
                buttons: [
                    { extend: 'excel', text: '<i class="ri-file-excel-2-line align-middle me-1"></i> Excel', className: 'btn btn-soft-success btn-sm border-0' },
                    { extend: 'pdf', text: '<i class="ri-file-pdf-line align-middle me-1"></i> PDF', className: 'btn btn-soft-danger btn-sm border-0' },
                    { extend: 'print', text: '<i class="ri-printer-line align-middle me-1"></i> Print', className: 'btn btn-soft-info btn-sm border-0' }
                ],
                language: getLanguageConfig(),
                drawCallback: handleFooterLayout
            });
        });

        basicTables.each(function() {
            if ($.fn.DataTable.isDataTable(this)) {
                $(this).DataTable().destroy();
            }

            $(this).DataTable({
                responsive: true,
                language: getLanguageConfig(),
                drawCallback: handleFooterLayout
            });
        });
    };

    function getLanguageConfig() {
        return {
            search: "",
            searchPlaceholder: "Search records...",
            "zeroRecords": '<div class="text-center py-4">' +
                        '<lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>' +
                        '<h5 class="mt-2 text-danger">No matching records found!</h5>' +
                        '</div>',
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "infoEmpty": "Showing 0 to 0 of 0 entries",
            paginate: {
                previous: "<i class='ri-arrow-left-s-line'>",
                next: "<i class='ri-arrow-right-s-line'>"
            }
        };
    }

    function handleFooterLayout(settings) {
        var api = this.api();
        var wrapper = $(this).closest('.dataTables_wrapper');
        
        wrapper.find('.dataTables_paginate .pagination').addClass('pagination-separated pagination-sm justify-content-center justify-content-sm-end mb-0');
        
        wrapper.find('.dataTables_filter input').addClass('form-control form-control-sm border-dashed');

        if (wrapper.find('.datatable-footer-row').length === 0) {
            var info = wrapper.find('.dataTables_info');
            var paginate = wrapper.find('.dataTables_paginate');
            
            paginate.wrap('<div class="row align-items-center mt-3 datatable-footer-row"></div>');
            paginate.wrap('<div class="col-sm-12 col-md-7"></div>');
            info.wrap('<div class="col-sm-12 col-md-5"></div>');
            info.parent().prependTo(wrapper.find('.datatable-footer-row'));
        }

        if (api.rows({ filter: 'applied' }).data().length === 0) {
            wrapper.find('.datatable-footer-row').hide();
        } else {
            wrapper.find('.datatable-footer-row').show();
        }
    }

    initDataTables();
});