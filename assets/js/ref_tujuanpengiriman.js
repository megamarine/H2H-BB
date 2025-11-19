$(document).ready(function () {
	list();

	$("#form-add").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Ref_tujuanpengiriman/addTujuanPengiriman/",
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

	$("#target-tujuanpengiriman").on("click", ".update-tujuanpengiriman", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Ref_tujuanpengiriman/dataUpdateTujuanPengiriman/",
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
			url: base_url + "Ref_tujuanpengiriman/updateTujuanPengiriman/",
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

	$("#target-tujuanpengiriman").on("click", ".delete-tujuanpengiriman", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Ref_tujuanpengiriman/deleteTujuanPengiriman/",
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
	$("#target-tujuanpengiriman").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Ref_tujuanpengiriman/tableTujuanPengiriman",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-tujuanpengiriman").html(data).hide();
			$("#table_tujuanpengiriman").dataTable({
				stateSave: true,
			});
			$("#target-tujuanpengiriman").show();
		},
	});
}
