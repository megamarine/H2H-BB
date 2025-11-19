$(document).ready(function () {
	list();

	$("#form-add").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Ref_jenistpb/addJenistpb/",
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

	$("#target-jenistpb").on("click", ".update-jenistpb", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Ref_jenistpb/dataUpdateJenistpb/",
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
			url: base_url + "Ref_jenistpb/updateJenistpb/",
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

	$("#target-jenistpb").on("click", ".delete-jenistpb", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Ref_jenistpb/deleteJenistpb/",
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
	$("#target-jenistpb").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Ref_jenistpb/tableJenistpb",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-jenistpb").html(data).hide();
			$("#table_jenistpb").dataTable({
				stateSave: true,
			});
			$("#target-jenistpb").show();
		},
	});
}
