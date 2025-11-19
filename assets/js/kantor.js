$(document).ready(function () {
	list();

	$("#add-kantor").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Kantor/addKantor/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#exampleModal").modal("hide");
					list();
					$("#add-kantor")[0].reset();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-kantor").on("click", ".update-kantor", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Kantor/dataUpdateKantor/",
			type: "post",
			dataType: "json",
			data: { id: id },
			success: function (data) {
				$("#target-update-kantor").html(data);
			},
		});
	});

	$("#update-kantor").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Kantor/updateKantor/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#modalUpdateKantor").modal("hide");
					list();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-kantor").on("click", ".delete-kantor", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Kantor/deleteKantor/",
				type: "post",
				dataType: "json",
				data: { id: id },
				success: function (data) {
					if (data.status) {
						list();
						notifikasi("success", data.message);
					} else {
						notifikasi("danger", data.message);
					}
				},
			});
		}
	});
});

function list() {
	$("#target-kantor").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Kantor/tableKantor",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-kantor").html(data).hide();
			$("#table_kantor").dataTable({
				stateSave: true,
			});
			$("#target-kantor").show();
		},
	});
}
