/* Media Library picker for the Project details image fields. */
jQuery(function ($) {
  $(document).on("click", ".ivanayao-pick", function (e) {
    e.preventDefault();
    var $btn = $(this);
    var $field = $("#" + $btn.data("target"));
    var multiple = String($btn.data("multiple")) === "1";
    var frame = wp.media({ title: $btn.text(), multiple: multiple ? "add" : false, library: { type: "image" } });
    frame.on("select", function () {
      var urls = frame.state().get("selection").map(function (a) { return a.toJSON().url; });
      if (multiple) {
        var current = $.trim($field.val());
        $field.val((current ? current + "\n" : "") + urls.join("\n"));
      } else {
        $field.val(urls[0] || "");
      }
    });
    frame.open();
  });
});
