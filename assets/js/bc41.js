$(document).ready(function () {
	if ($("#target-list-doc").length) {
		list();
	}

	if ($("#target-sec-dokumen").length) {
		list_dokumen();
	}

	if ($("#target-sec-kemasan").length) {
		list_kemasan();
	}

	if ($("#target-sec-kontainer").length) {
		list_kontainer();
	}

	if ($("#target-sec-barang41").length) {
		list_barang41();
	}

	$(".format-harga").on("change", function (e) {
		var num = $(this).val();
		var n = Number(num).toFixed(2);
		$(this).val(n);
	});

	$(".format-jumlah").on("change", function (e) {
		var num = $(this).val();
		var n = Number(num).toFixed(4);
		$(this).val(n);
	});

	$(".select2-barang").select2({
		minimumInputLength: 2,
		allowClear: true,
		placeholder: "Pilih Barang",
		dropdownParent: $("#exampleModal"),
		ajax: {
			url: base_url + "Bc41/dataBarang/",
			dataType: "json",
			type: "POST",
			quietMillis: 50,
			data: function (params) {
				var queryParameters = {
					term: params.term,
				};
				return queryParameters;
			},
			processResults: function (data) {
				return {
					results: $.map(data, function (item) {
						return {
							text: item.tag_value,
							id: item.tag_id,
						};
					}),
				};
			},
		},
	});

	$(".select2-bahanlokal").select2({
		minimumInputLength: 2,
		allowClear: true,
		placeholder: "Pilih Barang",
		dropdownParent: $("#tambahBahanLokalModal"),
		ajax: {
			url: base_url + "Bc41/dataBarangBahan/",
			dataType: "json",
			type: "POST",
			quietMillis: 50,
			data: function (params) {
				var queryParameters = {
					term: params.term,
				};
				return queryParameters;
			},
			processResults: function (data) {
				return {
					results: $.map(data, function (item) {
						return {
							text: item.tag_value,
							id: item.tag_id,
						};
					}),
				};
			},
		},
	});

	$(".modal-select2").select2({
		dropdownParent: $("#exampleModal"),
	});

	$(".kemasan-select2").select2({
		dropdownParent: $("#kemasanModal"),
	});

	$(".kontainer-select2").select2({
		dropdownParent: $("#kontainerModal"),
	});

	$(".bahanlokal-select2").select2({
		allowClear: true,
		dropdownParent: $("#tambahBahanLokalModal"),
		placeholder: function () {
			$(this).data("placeholder");
		},
	});

	$("#add-header").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addHeader/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				} else {
					notifikasi("error", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				}
			},
		});
	});

	$(".auto-fill-vendor").change(function (e) {
		e.preventDefault();
		var id = $(this).val();

		$.ajax({
			url: base_url + "Bc41/autoFillVendor/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				// $(".autofill-vendor-name").val(data.NAMA_VENDOR);
				// $(".autofill-vendor-npwp").val(data.NPWP);
				// $(".autofill-vendor-alamat").val(data.ALAMAT_VENDOR);

				let npwp = data.NPWP;
				let originalLength = npwp.length;
				
				if (npwp.length === 16) {
					npwp += '000000';
				}

				if (npwp.length === 22) {
					$("#label-npw-penerima-barang").text("NPWP / NITKU");
				} else {
					$("#label-npw-penerima-barang").text("NPWP"); // default balik ke NPWP
				}

				if (npwp.length === 22) {
					$("#kode-jenis-identitas").val("6");
				} else {
					$("#kode-jenis-identitas").val("5");
				}
			
				$(".autofill-vendor-name").val(data.NAMA_VENDOR);
				$(".autofill-vendor-npwp").val(npwp);
				$(".autofill-vendor-alamat").val(data.ALAMAT_VENDOR);
			},
		});
	});

	$("#add-entitas").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addEntitas/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				// console.log(data);
				if (data.status) {
					notifikasi("success", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				} else {
					notifikasi("error", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				}
			},
		});
	});

	$(".triger-fasilitas").change(function (e) {
		e.preventDefault();
		var id = $(this).val();

		if (id == 999) {
			$(".show-fasilitas").show();
		} else {
			$(".show-fasilitas").hide();
		}
	});

	$("#add-dokumen").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addDokumen/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_dokumen();
					$("#add-dokumen")[0].reset();
					$(".modal-select2").val(null).trigger("change");
					$("#exampleModal").modal("hide");
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-dokumen").on("click", ".update-sec-dokumen", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc41/dataUpdateSecDokumen/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-sec-dokumen").html(data);
			},
		});
	});

	$("#update-dokumen").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/updateDokumen/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_dokumen();
					$("#updateModal").modal("hide");
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-dokumen").on("click", ".delete-sec-dokumen", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc41/deleteSecDokumen/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_dokumen();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#add-pengangkut").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addPengangkut/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				} else {
					notifikasi("error", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				}
			},
		});
	});

	$("#add-kemasan").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addKemasan/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_kemasan();
					$("#add-kemasan")[0].reset();
					$(".kemasan-select2").val(null).trigger("change");
					$("#kemasanModal").modal("hide");
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-kemasan").on("click", ".update-sec-kemasan", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc41/dataUpdateSecKemasan/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-sec-kemasan").html(data);
			},
		});
	});

	$("#update-kemasan").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/updateKemasan/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_kemasan();
					$("#updateModalkemasan").modal("hide");
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-kemasan").on("click", ".delete-sec-kemasan", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc41/deleteSecKemasan/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_kemasan();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#add-kontainer").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addKontainer/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_kontainer();
					$("#add-kontainer")[0].reset();
					$(".kontainer-select2").val(null).trigger("change");
					$("#kontainerModal").modal("hide");
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-kontainer").on("click", ".update-sec-kontainer", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc41/dataUpdateSeckontainer/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-sec-kontainer").html(data);
			},
		});
	});

	$("#update-kontainer").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/updateKontainer/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_kontainer();
					$("#updateModalKontainer").modal("hide");
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-kontainer").on("click", ".delete-sec-kontainer", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc41/deleteSecKontainer/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_kontainer();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#add-transaksi").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addTransaksi/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				} else {
					notifikasi("error", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				}
			},
		});
	});

	$(".auto-fill-barang").change(function (e) {
		e.preventDefault();
		var id = $(this).val();
		$.ajax({
			url: base_url + "Bc41/autoFillBarang/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$(".autofill-barang-kode").val(data.KODE_BARANG);
				$(".autofill-barang-hs").val(data.KODE_HS);
				$(".autofill-barang-uraian").val(data.NAMA_BARANG);
				$(".autofill-barang-spesifikasi").val(data.SPESIFIKASI_BARANG);
			},
		});
	});

	$("#target-update-sec-barang").on(
		"change",
		".auto-fill-barang",
		function (e) {
			e.preventDefault();
			var id = $(this).val();
			$.ajax({
				url: base_url + "Bc41/autoFillBarang/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					$(".autofill-updatebarang-kode").val(data.KODE_BARANG);
					$(".autofill-updatebarang-hs").val(data.KODE_HS);
					$(".autofill-updatebarang-uraian").val(data.NAMA_BARANG);
					$(".autofill-updatebarang-spesifikasi").val(data.SPESIFIKASI_BARANG);
				},
			});
		}
	);

	$("#add-barang").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addBarang/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_barang41();
					$("#add-barang")[0].reset();
					$(".modal-select2").val(null).trigger("change");
					$("#exampleModal").modal("hide");
				} else {
					notifikasi("error", data.message);
					$("#exampleModal").modal("hide");
				}
			},
		});
	});

	$("#target-sec-barang41").on("click", ".update-sec-barang", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc41/dataUpdateSecBarang/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-sec-barang").html(data);
			},
		});
	});

	$("#update-barang").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/updateBarang/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_barang41();
					$("#updateModal").modal("hide");
				} else {
					notifikasi("error", data.message);
					$("#updateModal").modal("hide");
				}
			},
		});
	});

	$("#target-sec-barang41").on("click", ".delete-sec-barang", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc41/deleteSecBarang/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_barang41();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#target-sec-barang41").on("click", ".copy-sec-barang", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Copy Data?")) {
			$.ajax({
				url: base_url + "Bc41/copySecBarang/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_barang41();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#target-sec-barang41").on("click", ".bahan-baku-barang", function () {
		var id = $(this).data("id");
		$(".idbarang").val(id);
		bahan_lokal(id);
	});

	$(".auto-fill-bahan-lokal").change(function (e) {
		e.preventDefault();
		var id = $(this).val();
		$.ajax({
			url: base_url + "Bc41/autoFillBarang/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$(".autofill-bahan-lokal-kode").val(data.KODE_BARANG);
				$(".autofill-bahan-lokal-hs").val(data.KODE_HS);
				$(".autofill-bahan-lokal-uraian").val(data.NAMA_BARANG);
				$(".autofill-bahan-lokal-spesifikasi").val(data.SPESIFIKASI_BARANG);
			},
		});
	});

	$("#add-bahanbakubarang-lokal").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addBahanBakuLokal/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#tambahBahanLokalModal").modal("hide");
					$("#bahanBakuModal").modal("show");
					$("#add-bahanbakubarang-lokal")[0].reset();
					$(".bahanlokal-select2").val(null).trigger("change");
					bahan_lokal(data.idbarang);
					notifikasi("success", data.message);
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-bahan-lokal").on("click", ".update-bahan-lokal", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc41/dataUpdateBahanLokal/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-bahan-lokal").html(data);
			},
		});
	});

	$("#update-bahanbakubarang-lokal").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/updateBahanBakuLokal/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#updateBahanLokalModal").modal("hide");
					$("#bahanBakuModal").modal("show");
					bahan_lokal(data.idbarang);
					notifikasi("success", data.message);
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-bahan-lokal").on("click", ".delete-bahan-lokal", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc41/deleteBahanBakuLokal/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						bahan_lokal(data.idbarang);
						notifikasi("success", data.message);
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#add-pungutan").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addPungutan41/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				} else {
					notifikasi("error", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				}
			},
		});
	});

	$("#add-pernyataan").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc41/addPernyataan/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				} else {
					notifikasi("error", data.message);
					setTimeout(function () {
						window.location = data.redirect;
					}, 2000);
				}
			},
		});
	});

	$("#kirim-dokumen").click(function () {
		if (confirm("Yakin Kirim Data?")) {
			$("#kirim-dokumen").html(
				"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: white;'></i></center>"
			);

			$.ajax({
				url: base_url + "Bc41/sendDokumen/",
				type: "post",
				dataType: "json",
				data: {
					nomoraju: nomorAju,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
					} else {
						notifikasi("error", data.message);
					}
					$("#kirim-dokumen").html("Kirim Dokumen");
				},
			});
		}
	});

	$("#target-list-doc").on("click", ".detail-status", function (e) {
		$("#target-status").html(
			"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
		);
		var id = $(this).data("id");
		$.ajax({
			url: base_url + "Bc41/detailStatus/",
			type: "post",
			dataType: "json",
			data: {
				nomorAju: id,
			},
			success: function (data) {
				$("#target-status").html(data);
				setTimeout(function () {
					list();
				}, 2000);
			},
		});
	});

	$("#target-list-doc").on("click", ".copy-dokumen", function (e) {
		var id = $(this).data("id");

		if (confirm("Copy Dokumen Ke Aju Baru?")) {
			$.ajax({
				url: base_url + "Bc41/copyDok/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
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

	$("#new-aju").click(function (e) {
		e.preventDefault();
		var id = $(this).data("id");

		if (confirm("Yakin Ganti Nomor Aju?")) {
			$.ajax({
				url: base_url + "Bc41/newAju/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						setTimeout(function () {
							window.location = base_url + "Bc41";
						}, 2000);
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#target-list-doc").on("click", ".hapus-dokumen", function (e) {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc41/hapusDok/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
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

	$("#target-list-doc").on("click", ".sinkronasi", function (e) {
		var aju = $(this).data("id");

		$.ajax({
			url: base_url + "Singkronasi/tableSingkronasi/",
			type: "post",
			dataType: "json",
			data: {
				aju: aju,
			},
			success: function (data) {
				$("#target-singkronasi").html(data.view);
				if (data.response.status) {
					notifikasi("success", data.response.message);
				} else {
					notifikasi("error", data.response.message);
				}
			},
		});
	});
});

function list() {
	$("#target-list-doc").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc41/tableListDoc",
		type: "post",
		dataType: "json",
		success: function (data) {
			$("#target-list-doc").html(data).hide();
			$("#table-list-doc").dataTable({
				stateSave: true,
			});
			$("#target-list-doc").show();
		},
	});
}

function list_dokumen() {
	$("#target-sec-dokumen").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc41/table_sec_dokumen",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-dokumen").html(data).hide();
			$("#table-sec-dokumen").dataTable({
				stateSave: true,
			});
			$("#target-sec-dokumen").show();
		},
	});
}

function list_kemasan() {
	$("#target-sec-kemasan").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc41/table_sec_kemasan",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-kemasan").html(data).hide();
			$("#table-sec-kemasan").dataTable({
				stateSave: true,
			});
			$("#target-sec-kemasan").show();
		},
	});
}

function list_kontainer() {
	$("#target-sec-kontainer").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc41/table_sec_kontainer",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-kontainer").html(data).hide();
			$("#table-sec-kontainer").dataTable({
				stateSave: true,
			});
			$("#target-sec-kontainer").show();
		},
	});
}

function list_barang41() {
	$("#target-sec-barang41").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc41/table_sec_barang41",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-barang41").html(data).hide();
			$("#table-sec-barang").dataTable({
				stateSave: true,
			});
			$("#target-sec-barang41").show();
		},
	});
}

function bahan_lokal(id) {
	$("#target-bahan-lokal").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc41/tableBahanLokal",
		type: "post",
		dataType: "json",
		data: {
			idbarang: id,
		},
		success: function (data) {
			$("#target-bahan-lokal").html(data).hide();
			$("#table_bahan_lokal").dataTable({
				stateSave: true,
			});
			$("#target-bahan-lokal").show();
		},
	});
}

function formatangka(objek) {
	a = objek.value;
	split = a.split(".");
	b = split[0].replace(/[^\d]/g, "");
	c = "";
	panjang = b.length;
	j = 0;
	for (i = panjang; i > 0; i--) {
		j = j + 1;
		if (j % 3 == 1 && j != 1) {
			c = b.substr(i - 1, 1) + "," + c;
		} else {
			c = b.substr(i - 1, 1) + c;
		}
	}
	rupiah = split[1] != undefined ? c + "." + split[1] : c;
	objek.value = rupiah;
}
