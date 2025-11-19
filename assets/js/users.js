$(document).ready(function () {
	list();

	$("#add-users").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Users/addUsers/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
                    $("#modalAddUsers").modal("hide");
					$("#add-users")[0].reset();
					$(".custom-select2").val(null).trigger("change");
					notifikasi("success", data.message);
					list();
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-users").on("click", ".update-users", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Users/dataUpdateUsers/",
			type: "post",
			dataType: "json",
			data: { id: id },
			success: function (data) {
				$("#target-update-users").html(data);
			},
		});
	});

	$("#update-users").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Users/updateUsers/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#modalUpdateUsers").modal("hide");
					list();
					notifikasi("success", data.message);
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-users").on("click", ".delete-users", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Users/deleteUsers/",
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

	$("#target-users").on("click", ".reset-password", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Reset Password?")) {
			$.ajax({
				url: base_url + "Users/resetPass/",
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

	$("#change-password").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Users/newPassword/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});
});

function list() {
	$("#target-users").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Users/tableUsers",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-users").html(data).hide();
			$("#table_users").dataTable({
				stateSave: true,
			});
			$("#target-users").show();
		},
	});
}
