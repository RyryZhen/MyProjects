$("#dtrForm").submit(function (e) {
  e.preventDefault();
  $.ajax({
    url: "../ajax/timein_timeout.php",
    method: "POST",
    data: $(this).serialize(),
    success: function (res) {
      $("#msg").html(res);
    },
  });
});
