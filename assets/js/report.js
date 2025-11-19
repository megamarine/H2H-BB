$(document).ready(function () {
	
	$("#download-excell").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Report/exportExcell/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				// if (data.status) {
				// 	$("#exampleModal").modal("hide");
				// 	list();
				// 	$("#add-roles")[0].reset();
				// 	notifikasi("success", data.message);
				// } else {
				// 	notifikasi("danger", data.message);
				// }
			},
		});
	});
});