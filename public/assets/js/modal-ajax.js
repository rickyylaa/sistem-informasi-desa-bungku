function loadModal(elm) {
    var $elm = $(elm);
    var title = $elm.attr("data-title") || $elm.attr("title");
    var url = $elm.attr("href");
    var $icon = $elm.find("i");
    var modalSize = $elm.attr("data-modal-size") || "modal-xl";
    var $modalDialog = $("#ajaxModal .modal-dialog");

    $modalDialog.removeClass("modal-sm modal-lg modal-xl");
    if (modalSize) {
        $modalDialog.addClass(modalSize);
    }

    var originalIconClass = $icon.attr("class");
    $icon.attr("class", "fa fa-spinner fa-spin mr-1");
    $("#ajaxModalLabel").text(title);

    $.ajax({
        url: url,
        type: "GET",
        success: function(response) {
            $("#ajaxModal").modal({
                backdrop: "static",
                keyboard: false,
            });
            $("#ajaxModal .modal-body").html(response);
            $icon.attr("class", originalIconClass);
        },
        error: function(xhr) {
            alert('Gagal memuat halaman pembayaran');
            $icon.attr("class", originalIconClass);
        }
    });
}
