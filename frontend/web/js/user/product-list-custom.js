"use strict";
(function($) {
    "use strict";
    if (currentLang == 'en') {
        $('#other-table').not('.table-visa #other-table').dataTable({
            "order": [[6, 'desc']],
            "language": {
                "sProcessing":   "Processing...",
                "sLengthMenu":   "Show _MENU_ entries",
                "sZeroRecords":  "No matching records found",
                "sEmptyTable":   "No data available in table",
                "sInfo":         "Showing _START_ to _END_ of _TOTAL_ entries",
                "sInfoEmpty":    "Showing 0 to 0 of 0 entries",
                "sInfoFiltered": "(filtered from _MAX_ total entries)",
                "sInfoPostFix":  "",
                "sSearch":       "Search:",
                "sUrl":          "",
                "sInfoThousands":  ",",
                "sLoadingRecords": "Loading...",
                "oPaginate": {
                    "sFirst":    "First",
                    "sLast":     "Last",
                    "sNext":     "Next",
                    "sPrevious": "Previous"
                },
                "oAria": {
                    "sSortAscending":  ": activate to sort column ascending",
                    "sSortDescending": ": activate to sort column descending"
                },
            }
        });
    } else {
        $('#other-table').not('.table-visa #other-table').dataTable({
            "order": [[6, 'desc']],
        });
    }

    if (currentLang == 'en') {
        $('.table-visa table').dataTable({
            "order": [[5, 'desc']],
            "language": {
                "sProcessing":   "Processing...",
                "sLengthMenu":   "Show _MENU_ entries",
                "sZeroRecords":  "No matching records found",
                "sEmptyTable":   "No data available in table",
                "sInfo":         "Showing _START_ to _END_ of _TOTAL_ entries",
                "sInfoEmpty":    "Showing 0 to 0 of 0 entries",
                "sInfoFiltered": "(filtered from _MAX_ total entries)",
                "sInfoPostFix":  "",
                "sSearch":       "Search:",
                "sUrl":          "",
                "sInfoThousands":  ",",
                "sLoadingRecords": "Loading...",
                "oPaginate": {
                    "sFirst":    "First",
                    "sLast":     "Last",
                    "sNext":     "Next",
                    "sPrevious": "Previous"
                },
                "oAria": {
                    "sSortAscending":  ": activate to sort column ascending",
                    "sSortDescending": ": activate to sort column descending"
                },
            }
        });
    } else {
        $('.table-visa table').dataTable({
            "order": [[5, 'desc']],
        });
    }

    $(document).ready(function() {
        // Custom date sorting for 'DD.MM.YYYY (HH:MM)'
        $.fn.dataTable.ext.type.order['custom-date-pre'] = function(date) {
            var parts = date.match(/(\d{2})\.(\d{2})\.(\d{4}) \((\d{2}):(\d{2})\)/);
            if (parts) {
                return new Date(
                    parts[3],
                    parts[2] - 1,
                    parts[1],
                    parts[4],
                    parts[5]
                ).getTime();
            } else {
                return 0;
            }
        };

        if (currentLang == 'en') {
            var table = $('#report-table').DataTable({
                "columnDefs": [
                    { "type": "custom-date", "targets": 1 }
                ],
                "order": [[1, 'desc']],
                "language": {
                    "sProcessing":   "Processing...",
                    "sLengthMenu":   "Show _MENU_ entries",
                    "sZeroRecords":  "No matching records found",
                    "sEmptyTable":   "No data available in table",
                    "sInfo":         "Showing _START_ to _END_ of _TOTAL_ entries",
                    "sInfoEmpty":    "Showing 0 to 0 of 0 entries",
                    "sInfoFiltered": "(filtered from _MAX_ total entries)",
                    "sInfoPostFix":  "",
                    "sSearch":       "Search:",
                    "sUrl":          "",
                    "sInfoThousands":  ",",
                    "sLoadingRecords": "Loading...",
                    "oPaginate": {
                        "sFirst":    "First",
                        "sLast":     "Last",
                        "sNext":     "Next",
                        "sPrevious": "Previous"
                    },
                    "oAria": {
                        "sSortAscending":  ": activate to sort column ascending",
                        "sSortDescending": ": activate to sort column descending"
                    },
                }
            });
        } else {
            var table = $('#report-table').DataTable({
                "columnDefs": [
                    { "type": "custom-date", "targets": 1 }
                ],
                "order": [[1, 'desc']]
            });
        }

        // Filter rows by the selected date range
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var inputDates = $('#date-range').val();

            if (!inputDates) {
                return true;
            }

            // Split the input value into startDate and endDate
            var dateRange = inputDates.split(' - ');
            var startDate = parseDate(dateRange[0].trim(), false);
            var endDate = parseDate(dateRange[1].trim(), true);

            // Get the date from the table's second column (adjust the index if necessary)
            var rowDateStr = data[1];
            var rowDate = parseDate(rowDateStr);

            // Check if the row date is within the selected date range
            if (rowDate) {
                return rowDate >= startDate && rowDate <= endDate;
            }

            return false;
        });

        $('#date-range').datepicker({
            format: 'dd.mm.yyyy',
            autoHide: true,
            multipleDates: true,
            onSelect: function (fd, d, e) {
                table.draw();
            }
        });

        // Helper function to parse 'DD.MM.YYYY' into a Date object
        function parseDate(dateString, isEndDate = false) {
            // Updated regex to allow both formats: with and without time
            var match = dateString.match(/^\s*(\d{2})\.(\d{2})\.(\d{4})(?:\s+\((\d{2}):(\d{2})\))?\s*$/);

            if (!match) {
                return null;
            }

            var hours = isEndDate ? 23 : 0; // End date at 23:59, start date at 00:00
            var minutes = isEndDate ? 59 : 0; // Set minutes to 59 for end date

            return new Date(match[3], match[2] - 1, match[1], hours, minutes);
        }

        $('#employee-select').on('change', function() {
            var selectedValue = $(this).val();

            table.search('').draw();

            // Custom search function
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (!selectedValue) {
                    return true;
                }

                var employeeName = data[3];
                var regex = new RegExp(selectedValue, 'i');

                return regex.test(employeeName);
            });

            table.draw();

            $.fn.dataTable.ext.search.pop();
        });
    });


    let commonOptions = {
        "order": [[7, 'desc']],
        "columnDefs": [
            { "searchable": false, "targets": [0, 3, 4, 5] }
        ]
    };

    if (currentLang == 'en') {
        commonOptions.language = {
            "sProcessing": "Processing...",
            "sLengthMenu": "Show _MENU_ entries",
            "sZeroRecords": "No matching records found",
            "sEmptyTable": "No data available in table",
            "sInfo": "Showing _START_ to _END_ of _TOTAL_ entries",
            "sInfoEmpty": "Showing 0 to 0 of 0 entries",
            "sInfoFiltered": "(filtered from _MAX_ total entries)",
            "sInfoPostFix": "",
            "sSearch": "Search:",
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "Loading...",
            "oPaginate": {
                "sFirst": "First",
                "sLast": "Last",
                "sNext": "Next",
                "sPrevious": "Previous"
            },
            "oAria": {
                "sSortAscending": ": activate to sort column ascending",
                "sSortDescending": ": activate to sort column descending"
            },
        };
    }

    let dataTable = $('#basic-1').DataTable(commonOptions);

    $('#table__search-btn').on('click', function(e) {
        e.preventDefault();

        $('.modal.search').modal('hide');

        let valueFormId = $('#value__order-id').val();
        let valueFormSurname = $('#value__order-surname').val();
        let valueFormStatus = $('#value__order-status').val();
        let valueFormCity = $('#value__order-city').val();

        let combinedSearchValue = valueFormId + ' ' + valueFormSurname + ' ' + valueFormStatus + ' ' + valueFormCity;
        console.log(combinedSearchValue);

        if (combinedSearchValue.trim() !== '') {
            dataTable.search(combinedSearchValue).draw();
            $('.clear-table').show();
        } else {
            dataTable.search('').draw();
            $('.clear-table').hide();
        }
    });

    $('.clear-table').on('click', function(e) {
        e.preventDefault();
        let valueFormId = $('#value__order-id');
        let valueFormSurname = $('#value__order-surname');
        let valueFormStatus = $('#value__order-status');
        let valueFormCity = $('#value__order-city');

        valueFormId.val('');
        valueFormSurname.val('');
        valueFormStatus.val('');
        valueFormCity.val('');
        dataTable.search('').columns().search('').draw();
        $(this).hide();
    });
})(jQuery);