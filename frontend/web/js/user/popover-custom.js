"use strict";
$(function () {
    $('.example-popover').popover({
        container: 'body'
    });
    $('.example-popover').on('mouseenter', function() {
        $('.example-popover').not(this).popover('hide');

        $(this).popover('show');
    });
    $('.example-popover').on('mouseleave', function() {
        $(this).popover('hide');
    });
    var dcolor = $(".example-popover").attr("data-theme");
    if(dcolor == "dark") {
        $(".popover").addClass("bg-dark");
    }
})