jQuery.noConflict();

(function ($) {
    $(function () {
        $("body").removeClass("no-js");

        var $wpAdminBar = $("#wpadminbar");
        if ($wpAdminBar.length) {
            $(".logged-in .navbar").css("margin-top", $wpAdminBar.height() + "px");
        }

        $("img.svg").each(function () {
            var $img = $(this),
                imgID = $img.attr("id"),
                imgClass = $img.attr("class"),
                imgURL = $img.attr("src");

            $.get(
                imgURL,
                function (data) {
                    var $svg = $(data).find("svg");
                    if (imgID) $svg.attr("id", imgID);
                    if (imgClass) $svg.attr("class", imgClass + " replaced-svg");
                    $svg.removeAttr("xmlns:a");
                    $img.replaceWith($svg);
                },
                "xml",
            );
        });

        function onScroll() {
            var sc = $(window).scrollTop();
            $("body")
                .toggleClass("scrolled", sc > 0)
                .toggleClass("not-scrolled", sc === 0);
        }

        onScroll();
        $(window).on("scroll", onScroll);

        $('a[href*="#"]')
            .not('[href="#"]')
            .not('[href="#0"]')
            .on("click", function (e) {
                if (
                    location.pathname.replace(/^\//, "") === this.pathname.replace(/^\//, "") &&
                    location.hostname === this.hostname
                ) {
                    var target = $(this.hash);
                    target = target.length ? target : $("[name=" + this.hash.slice(1) + "]");

                    if (target.length) {
                        e.preventDefault();
                        $("html, body").animate({ scrollTop: target.offset().top }, 1000, function () {
                            var $t = $(target).focus();
                            if (!$t.is(":focus")) {
                                $t.attr("tabindex", "-1").focus();
                            }
                        });
                    }
                }
            });

        if (typeof AOS !== "undefined") {
            AOS.init();
        }
    });
})(jQuery);
