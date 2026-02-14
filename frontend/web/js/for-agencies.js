$(document).ready(function () {
    $(".show-more").click(function () {
        if ($(".text").hasClass("show-more-height")) {
            $(this).text("Свернуть");
        } else {
            $(this).text("Подробнее");
        }

        $(".text").toggleClass("show-more-height");
    });
});