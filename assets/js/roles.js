$(document).ready(function () {
	list();

	$("#add-roles").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Roles/addRoles/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#exampleModal").modal("hide");
					list();
					$("#add-roles")[0].reset();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-roles").on("click", ".update-roles", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Roles/dataUpdateRoles/",
			type: "post",
			dataType: "json",
			data: { id: id },
			success: function (data) {
				$("#target-update-roles").html(data);
			},
		});
	});

	$("#update-roles").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Roles/updateRoles/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#modalUpdateRoles").modal("hide");
					list();
					notifikasi("success", data.message);
				} else {
					notifikasi("danger", data.message);
				}
			},
		});
	});

	$("#target-roles").on("click", ".delete-roles", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Roles/deleteRoles/",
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
	$("#target-roles").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Roles/tableRoles",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-roles").html(data).hide();
			$("#table_roles").dataTable({
				stateSave: true,
			});
			$("#target-roles").show();
		},
	});
}
