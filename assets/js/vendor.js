$(document).ready(function () {
	list();

	$("#add-vendor").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Vendor/addVendor/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#exampleModal").modal("hide");
					list();
					$("#add-vendor")[0].reset();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-vendor").on("click", ".update-vendor", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Vendor/dataUpdateVendor/",
			type: "post",
			dataType: "json",
			data: { id: id },
			success: function (data) {
				$("#target-update-vendor").html(data);
			},
		});
	});

	$("#update-vendor").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Vendor/updateVendor/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#modalUpdateVendor").modal("hide");
					list();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-vendor").on("click", ".delete-vendor", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Vendor/deleteVendor/",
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
	$("#target-vendor").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Vendor/tableVendor",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-vendor").html(data).hide();
			$("#table_vendor").dataTable({
				stateSave: true,
			});
			$("#target-vendor").show();
		},
	});
}
