$(document).ready(function () {
	$("#form-auth").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Auth/login/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					setTimeout(function () {
						location.reload(true);
					}, 3000);
					$("#notif").html(data.messege);
				} else {
					$("#notif").html(data.messege);
				}
			},
		});
	});
});
