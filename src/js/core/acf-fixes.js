jQuery.noConflict();

(function ($) {
    if (typeof acf !== "undefined") {
        acf.add_action("ready append", function ($el) {
            $el.find(".acf-date-picker").each(function () {
                $(this).datepicker("option", { dateFormat: "mm/dd/yy" });
            });

            $el.find(".acf-time-picker").each(function () {
                $(this).timepicker("option", { timeFormat: "hh:mm tt" });
            });
        });
    }
})(jQuery);
