$(document).ready(function () {
	list();

	$("#add-barang").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Barang/addBarang/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#exampleModal").modal("hide");
					list();
					$("#add-barang")[0].reset();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-barang").on("click", ".update-barang", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Barang/dataUpdateBarang/",
			type: "post",
			dataType: "json",
			data: { id: id },
			success: function (data) {
				$("#target-update-barang").html(data);
			},
		});
	});

	$("#update-barang").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Barang/updateBarang/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#modalUpdateBarang").modal("hide");
					list();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-barang").on("click", ".delete-barang", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Barang/deleteBarang/",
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
	$("#target-barang").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Barang/tableBarang",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-barang").html(data).hide();
			$("#table_barang").dataTable({
				stateSave: true,
			});
			$("#target-barang").show();
		},
	});
}
