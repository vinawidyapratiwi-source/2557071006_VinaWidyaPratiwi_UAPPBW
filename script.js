document.addEventListener("DOMContentLoaded", function () {
    var tautan = document.querySelectorAll("[data-konfirm]");
    tautan.forEach(function (el) {
        el.addEventListener("click", function (event) {
            if (!confirm(el.getAttribute("data-konfirm"))) {
                event.preventDefault();
            }
        });
    });
});
