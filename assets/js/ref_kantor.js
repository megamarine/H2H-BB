$(document).ready(function () {
	list();

	$("#form-add").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Ref_kantor/addKantor/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
                    $("#modalAdd").modal("hide");
					$("#form-add")[0].reset();
					notifikasi("success", data.message);
					list();
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-kantor").on("click", ".update-kantor", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Ref_kantor/dataUpdateKantor/",
			type: "post",
			dataType: "json",
			data: { id: id },
			success: function (data) {
				$("#target-update").html(data);
			},
		});
	});

	$("#form-update").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Ref_kantor/updateKantor/",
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

	$("#target-kantor").on("click", ".delete-kantor", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Ref_kantor/deleteKantor/",
				type: "post",
				dataType: "json",
				data: { id: id },
				success: function (data) {
					if (data.status) {
						list();
						notifikasi("success", data.message);
					} else {
						notifikasi("error", data.message);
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
		url: base_url + "Ref_kantor/tableKantor",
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
