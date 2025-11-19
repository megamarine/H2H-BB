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

	if ($("#target-sec-barang").length) {
		list_barang();
	}

	if ($("#target-sec-pungutan").length) {
		list_pungutan();
	}

	if ($("#target-sec-jaminan").length) {
		list_jaminan();
	}

	$(".modal-select2").select2({
		dropdownParent: $("#exampleModal"),
	});

	$(".kemasan-select2").select2({
		dropdownParent: $("#kemasanModal"),
	});

	$(".kontainer-select2").select2({
		dropdownParent: $("#kontainerModal"),
	});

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

	$(".bahanlokal-select2").select2({
		allowClear: true,
		dropdownParent: $("#tambahBahanLokalModal"),
		placeholder: function () {
			$(this).data("placeholder");
		},
	});

	$(".bahanimport-select2").select2({
		allowClear: true,
		dropdownParent: $("#tambahBahanImportModal"),
		placeholder: function () {
			$(this).data("placeholder");
		},
	});

	$(".select2-barang").select2({
		minimumInputLength: 2,
		allowClear: true,
		placeholder: "Pilih Barang",
		dropdownParent: $("#exampleModal"),
		ajax: {
			url: base_url + "Bc261/dataBarang/",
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

	$(".select2-bahanimport").select2({
		minimumInputLength: 2,
		allowClear: true,
		placeholder: "Pilih Barang",
		dropdownParent: $("#tambahBahanImportModal"),
		ajax: {
			url: base_url + "Bc261/dataBarangBahan/",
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
			url: base_url + "Bc261/dataBarangBahan/",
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

	$("#add-header").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addHeader/",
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
			url: base_url + "Bc261/autoFillVendor/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {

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
				// $(".autofill-vendor-typefp").val(data.TYPE_FP);

				// $(".autofill-vendor-name").val(data.NAMA_VENDOR);
				// $(".autofill-vendor-npwp").val(data.NPWP);
				// $(".autofill-vendor-alamat").val(data.ALAMAT_VENDOR);
			},
		});
	});

	$("#add-entitas").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addEntitas/",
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
			url: base_url + "Bc261/addDokumen/",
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
			url: base_url + "Bc261/dataUpdateSecDokumen/",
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
			url: base_url + "Bc261/updateDokumen/",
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
				url: base_url + "Bc261/deleteSecDokumen/",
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
			url: base_url + "Bc261/addPengangkut/",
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
			url: base_url + "Bc261/addKemasan/",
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
			url: base_url + "Bc261/dataUpdateSecKemasan/",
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
			url: base_url + "Bc261/updateKemasan/",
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
				url: base_url + "Bc261/deleteSecKemasan/",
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
			url: base_url + "Bc261/addKontainer/",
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
			url: base_url + "Bc261/dataUpdateSeckontainer/",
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
			url: base_url + "Bc261/updateKontainer/",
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
				url: base_url + "Bc261/deleteSecKontainer/",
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

	$("#get-valuta").click(function () {
		var valuta = $("#valuta").val();

		if (valuta) {
			$("#get-valuta").html(
				"<i class='fa fa-spinner fa-2x fa-pulse animated' style='color: white;'></i>"
			);
			$.ajax({
				url: base_url + "Bc261/getValuta",
				type: "post",
				dataType: "json",
				data: {
					valuta: valuta,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						$("#ndpbm").val(Number(data.value).toFixed(4));
					} else {
						notifikasi("error", data.message);
					}
					$("#get-valuta").html("Get Kurs");
				},
			});
		} else {
			notifikasi("error", "Pilih Kode Valuta");
		}
	});

	$("#add-transaksi").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addTransaksi/",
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
			url: base_url + "Bc261/autoFillBarang/",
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

	$("#add-barang").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addBarang/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_barang();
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

	$("#target-sec-barang").on("click", ".copy-sec-barang", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Copy Data?")) {
			$.ajax({
				url: base_url + "Bc261/copySecBarang/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_barang();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#target-sec-barang").on("click", ".update-sec-barang", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc261/dataUpdateSecBarang/",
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

	$("#target-update-sec-barang").on(
		"change",
		".auto-fill-barang",
		function (e) {
			e.preventDefault();
			var id = $(this).val();
			$.ajax({
				url: base_url + "Bc261/autoFillBarang/",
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

	$("#update-barang").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/updateBarang/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_barang();
					$("#updateModal").modal("hide");
				} else {
					notifikasi("error", data.message);
					$("#updateModal").modal("hide");
				}
			},
		});
	});

	$("#target-sec-barang").on("click", ".delete-sec-barang", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc261/deleteSecBarang/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_barang();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$(".auto-fill-bahan-import").change(function (e) {
		e.preventDefault();
		var id = $(this).val();
		$.ajax({
			url: base_url + "Bc261/autoFillBarang/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$(".autofill-bahan-import-kode").val(data.KODE_BARANG);
				$(".autofill-bahan-import-hs").val(data.KODE_HS);
				$(".autofill-bahan-import-uraian").val(data.NAMA_BARANG);
				$(".autofill-bahan-import-spesifikasi").val(data.SPESIFIKASI_BARANG);
			},
		});
	});

	$(".auto-fill-bahan-lokal").change(function (e) {
		e.preventDefault();
		var id = $(this).val();
		$.ajax({
			url: base_url + "Bc261/autoFillBarang/",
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

	$("#target-sec-barang").on("click", ".bahan-baku-barang", function () {
		var id = $(this).data("id");
		$(".idbarang").val(id);

		bahan_import(id);
		bahan_lokal(id);
	});

	$("#add-bahanbakubarang-import").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addBahanBakuImport/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#tambahBahanImportModal").modal("hide");
					$("#bahanBakuModal").modal("show");
					$("#add-bahanbakubarang-import")[0].reset();
					$(".bahanimport-select2").val(null).trigger("change");
					bahan_import(data.idbarang);
					notifikasi("success", data.message);
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-bahan-import").on("click", ".update-bahan-import", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc261/dataUpdateBahanImport/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-bahan-import").html(data);
			},
		});
	});

	$("#update-bahanbakubarang-import").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/updateBahanBakuImport/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#updateBahanImportModal").modal("hide");
					$("#bahanBakuModal").modal("show");
					bahan_import(data.idbarang);
					notifikasi("success", data.message);
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-bahan-import").on("click", ".delete-bahan-import", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc261/deleteBahanBakuImport/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						bahan_import(data.idbarang);
						notifikasi("success", data.message);
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#add-bahanbakubarang-lokal").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addBahanBakuLokal/",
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
					bahan_import(data.idbarang);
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
			url: base_url + "Bc261/dataUpdateBahanLokal/",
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
			url: base_url + "Bc261/updateBahanBakuLokal/",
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
				url: base_url + "Bc261/deleteBahanBakuLokal/",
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

	$("#add-jaminan").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addJaminan/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#exampleModal").modal("hide");
					$(".modal-select2").val(null).trigger("change");
					notifikasi("success", data.message);
					list_jaminan();
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-jaminan").on("click", ".update-sec-jaminan", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc261/dataUpdateJaminan/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-sec-jaminan").html(data);
			},
		});
	});

	$("#update-jaminan").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/updateJaminan/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					$("#updateModal").modal("hide");
					notifikasi("success", data.message);
					list_jaminan();
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#target-sec-jaminan").on("click", ".delete-sec-jaminan", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc261/deleteJaminan/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_jaminan();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#update-pungutan").click(function () {
		$.ajax({
			url: base_url + "Bc261/updatePungutan/",
			type: "post",
			dataType: "json",
			data: {
				nomoraju: nomorAju,
			},
			success: function (data) {
				if (data.status) {
					list_pungutan();
					notifikasi("success", data.message);
				} else {
					list_pungutan();
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#add-pernyataan").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc261/addPernyataan/",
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

	$("#target-list-doc").on("click", ".copy-dokumen", function (e) {
		var id = $(this).data("id");

		if (confirm("Copy Dokumen Ke Aju Baru?")) {
			$.ajax({
				url: base_url + "Bc261/copyDok/",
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
				url: base_url + "Bc261/newAju/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						setTimeout(function () {
							window.location = base_url + "Bc261";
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
				url: base_url + "Bc261/hapusDok/",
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

	$("#kirim-dokumen").click(function () {
		if (confirm("Yakin Kirim Data?")) {
			$("#kirim-dokumen").html(
				"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: white;'></i></center>"
			);

			$.ajax({
				url: base_url + "Bc261/sendDokumen/",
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
			"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
		);
		var id = $(this).data("id");
		$.ajax({
			url: base_url + "Bc261/detailStatus/",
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
		url: base_url + "Bc261/tableListDoc",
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
		url: base_url + "Bc261/table_sec_dokumen",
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
		url: base_url + "Bc261/table_sec_kemasan",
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
		url: base_url + "Bc261/table_sec_kontainer",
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

function list_barang() {
	$("#target-sec-barang").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc261/table_sec_barang",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-barang").html(data).hide();
			$("#table-sec-barang").dataTable({
				stateSave: true,
			});
			$("#target-sec-barang").show();
		},
	});
}

function bahan_import(id) {
	$("#target-bahan-import").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc261/tableBahanImport",
		type: "post",
		dataType: "json",
		data: {
			idbarang: id,
		},
		success: function (data) {
			$("#target-bahan-import").html(data).hide();
			$("#table_bahan_import").dataTable({
				stateSave: true,
			});
			$("#target-bahan-import").show();
		},
	});
}

function bahan_lokal(id) {
	$("#target-bahan-lokal").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc261/tableBahanLokal",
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

function list_jaminan() {
	$("#target-sec-jaminan").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc261/table_sec_jaminan",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-jaminan").html(data).hide();
			$("#table-sec-jaminan").dataTable({
				stateSave: true,
			});
			$("#target-sec-jaminan").show();
		},
	});
}

function list_pungutan() {
	$("#target-sec-pungutan").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc261/table_sec_pungutan",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-pungutan").html(data).hide();
			$("#table-sec-pungutan").dataTable({
				stateSave: true,
			});
			$("#target-sec-pungutan").show();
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
