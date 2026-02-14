
$(".delete-all-button").on("click", function() {
    var selectedIds = $("#user-gridview-1").yiiGridView("getSelectedRows");
    $.ajax({
        url: 'delete-all',
        data: {
            ids: selectedIds,
        },
        method: 'POST',
        success: function (response) {
            location.reload();
        },
    });
});