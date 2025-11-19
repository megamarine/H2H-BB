$(document).ready(function () {
	list();

	$("#target-aju").on("click", ".update-aju", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Aju/dataUpdateAju/",
			type: "post",
			dataType: "json",
			data: { id: id },
			success: function (data) {
				$("#target-update-aju").html(data);
			},
		});
	});

	$("#update-aju").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Aju/updateAju/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#modalUpdate").modal("hide");
					list();
					notifikasi("success", data.message);
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});
});

function list() {
	$("#target-aju").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Aju/tableAju",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-aju").html(data).hide();
			$("#target-aju").show();
		},
	});
}
