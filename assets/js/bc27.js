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

	if ($("#target-sec-barang27").length) {
		list_barang27();
	}

	if ($("#target-sec-pungutan").length) {
		list_pungutan();
	}

	$(".kemasan-select2").select2({
		dropdownParent: $("#kemasanModal"),
	});

	$(".kontainer-select2").select2({
		dropdownParent: $("#kontainerModal"),
	});

	$(".modal-select2").select2({
		dropdownParent: $("#exampleModal"),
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
			url: base_url + "Bc27/dataBarang/",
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
			url: base_url + "Bc27/dataBarangBahan/",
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
			url: base_url + "Bc27/dataBarangBahan/",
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

	$("#add-header").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc27/addHeader/",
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

	$("#add-entitas").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc27/addEntitas/",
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

	$(".auto-fill-kantor").change(function (e) {
		e.preventDefault();
		var id = $(this).val();

		$.ajax({
			url: base_url + "Bc27/autoFillKantor/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$(".autofill-kantor-nama").val(data.NAMA_KANTOR);
				$(".autofill-kantor-npwp").val(data.NPWP + "000000");
				$(".autofill-kantor-alamat").val(data.ALAMAT_KANTOR);
				$(".autofill-kantor-no-izin-tpb").val(data.NO_IZIN_TPB);
				$(".autofill-kantor-tgl-izin-tpb").val(data.TANGGAL_IZIN_TPB);
				// $(".autofill-kantor-nitku").val(data.NPWP + "000000");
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
			url: base_url + "Bc27/addDokumen/",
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
			url: base_url + "Bc27/dataUpdateSecDokumen/",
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
			url: base_url + "Bc27/updateDokumen/",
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
				url: base_url + "Bc27/deleteSecDokumen/",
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
			url: base_url + "Bc27/addPengangkut/",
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
			url: base_url + "Bc27/addKemasan/",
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
			url: base_url + "Bc27/dataUpdateSecKemasan/",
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
			url: base_url + "Bc27/updateKemasan/",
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
				url: base_url + "Bc27/deleteSecKemasan/",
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
			url: base_url + "Bc27/addKontainer/",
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
			url: base_url + "Bc27/dataUpdateSeckontainer/",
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
			url: base_url + "Bc27/updateKontainer/",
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
				url: base_url + "Bc27/deleteSecKontainer/",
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
				url: base_url + "Bc27/getValuta",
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
			url: base_url + "Bc27/addTransaksi/",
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
			url: base_url + "Bc27/autoFillBarang/",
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

	$("#target-update-sec-barang27").on(
		"change",
		".auto-fill-barang",
		function (e) {
			e.preventDefault();
			var id = $(this).val();
			$.ajax({
				url: base_url + "Bc27/autoFillBarang/",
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

	$("#add-barang27").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc27/addBarang27/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_barang27();
					$("#add-barang27")[0].reset();
					$(".modal-select2").val(null).trigger("change");
					$("#exampleModal").modal("hide");
				} else {
					notifikasi("error", data.message);
					$("#exampleModal").modal("hide");
				}
			},
		});
	});

	$("#target-sec-barang27").on("click", ".copy-sec-barang27", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Copy Data?")) {
			$.ajax({
				url: base_url + "Bc27/copySecBarang27/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_barang27();
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#target-sec-barang27").on("click", ".bahan-baku-barang27", function () {
		var id = $(this).data("id");
		$(".idbarang").val(id);

		bahan_import(id);
		bahan_lokal(id);
	});

	$("#target-sec-barang27").on("click", ".update-sec-barang27", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc27/dataUpdateSecBarang27/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				$("#target-update-sec-barang27").html(data);
			},
		});
	});

	$("#update-barang27").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc27/updateBarang27/",
			type: "post",
			dataType: "json",
			data: $(this).serialize(),
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					list_barang27();
					$("#updateModal").modal("hide");
				} else {
					notifikasi("error", data.message);
					$("#updateModal").modal("hide");
				}
			},
		});
	});

	$("#target-sec-barang27").on("click", ".delete-sec-barang27", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc27/deleteSecBarang27/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						list_barang27();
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
			url: base_url + "Bc27/autoFillBarang/",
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
			url: base_url + "Bc27/autoFillBarang/",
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

	$("#add-bahanbakubarang-import").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc27/addBahanBakuImport/",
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
			url: base_url + "Bc27/dataUpdateBahanImport/",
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
			url: base_url + "Bc27/updateBahanBakuImport/",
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
				url: base_url + "Bc27/deleteBahanBakuImport/",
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
			url: base_url + "Bc27/addBahanBakuLokal/",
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
			url: base_url + "Bc27/dataUpdateBahanLokal/",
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
			url: base_url + "Bc27/updateBahanBakuLokal/",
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
				url: base_url + "Bc27/deleteBahanBakuLokal/",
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

	$("#update-pungutan").click(function () {
		$.ajax({
			url: base_url + "Bc27/updatePungutan/",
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
			url: base_url + "Bc27/addPernyataan/",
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
				url: base_url + "Bc27/sendDokumen/",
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

	$("#new-aju").click(function (e) {
		e.preventDefault();
		var id = $(this).data("id");

		if (confirm("Yakin Ganti Nomor Aju?")) {
			$.ajax({
				url: base_url + "Bc27/newAju/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						setTimeout(function () {
							window.location = base_url + "Bc27";
						}, 2000);
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#target-list-doc").on("click", ".copy-dokumen", function (e) {
		var id = $(this).data("id");

		if (confirm("Copy Dokumen Ke Aju Baru?")) {
			$.ajax({
				url: base_url + "Bc27/copyDok/",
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

	$("#target-list-doc").on("click", ".hapus-dokumen", function (e) {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc27/hapusDok/",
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

	$("#target-list-doc").on("click", ".detail-status", function (e) {
		$("#target-status").html(
			"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
		);
		var id = $(this).data("id");
		$.ajax({
			url: base_url + "Bc27/detailStatus/",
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

	// document.getElementById("jns_npwp").addEventListener("change", function() {
    //     var nitkuGroup = document.getElementById("nitku_group");
    //     if (this.value === "6") {
    //         nitkuGroup.style.display = "block";
    //     } else {
    //         nitkuGroup.style.display = "none";
    //     }
    // });

	// document.getElementById("jns_npwp_tujuan").addEventListener("change", function() {
    //     var nitkutujuanGroup = document.getElementById("nitku_tujuan_group");
    //     if (this.value === "6") {
    //         nitkutujuanGroup.style.display = "block";
    //     } else {
    //         nitkutujuanGroup.style.display = "none";
    //     }
    // });

	// document.getElementById("jns_npwp_pemilik").addEventListener("change", function() {
    //     var nitkupemilikGroup = document.getElementById("nitku_pemilik_group");
    //     if (this.value === "6") {
    //         nitkupemilikGroup.style.display = "block";
    //     } else {
    //         nitkupemilikGroup.style.display = "none";
    //     }
    // });

	//  // Ambil elemen select dan input
	//  const selectJenisNPWP = document.getElementById('jns_npwp');
	//  const npwpInput = document.getElementById('npwpInput');
 
	//  // Tambahkan event listener untuk perubahan pada select
	//  selectJenisNPWP.addEventListener('change', function() {
	// 	 // Set nilai input dengan nilai yang dipilih dari select
	// 	 npwpInput.value = selectJenisNPWP.value;
	//  });
 
	//  // Inisialisasi nilai input dengan nilai default yang dipilih
	//  npwpInput.value = selectJenisNPWP.value;

	// //  npwp tujuan
	// const selectJenisNPWPTujuan = document.getElementById('jns_npwp_tujuan');
	// const npwpInputTujuan = document.getElementById('npwp_tujuan');
 
	//  // Tambahkan event listener untuk perubahan pada select
	//  selectJenisNPWPTujuan.addEventListener('change', function() {
	// 	 // Set nilai input dengan nilai yang dipilih dari select
	// 	 npwpInputTujuan.value = selectJenisNPWPTujuan.value;
	//  });
 
	//  // Inisialisasi nilai input dengan nilai default yang dipilih
	//  npwpInputTujuan.value = selectJenisNPWPTujuan.value;

	// //  npwp pemilik
	// const selectJenisNPWPPemilik = document.getElementById('jns_npwp_pemilik');
	// const npwpInputPemilik = document.getElementById('npwp_pemilik');
 
	//  // Tambahkan event listener untuk perubahan pada select
	//  selectJenisNPWPPemilik.addEventListener('change', function() {
	// 	 // Set nilai input dengan nilai yang dipilih dari select
	// 	 npwpInputPemilik.value = selectJenisNPWPPemilik.value;
	//  });
 
	//  // Inisialisasi nilai input dengan nilai default yang dipilih
	//  npwpInputPemilik.value = selectJenisNPWPPemilik.value;
});

function list() {
	$("#target-list-doc").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: #142127;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc27/tableListDoc",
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
		url: base_url + "Bc27/table_sec_dokumen",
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
		url: base_url + "Bc27/table_sec_kemasan",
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
		url: base_url + "Bc27/table_sec_kontainer",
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

function list_barang27() {
	$("#target-sec-barang27").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc27/table_sec_barang27",
		type: "post",
		dataType: "json",
		data: {
			nomoraju: nomorAju,
		},
		success: function (data) {
			$("#target-sec-barang27").html(data).hide();
			$("#table-sec-barang").dataTable({
				stateSave: true,
			});
			$("#target-sec-barang27").show();
		},
	});
}

function bahan_import(id) {
	$("#target-bahan-import").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc27/tableBahanImport",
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
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc27/tableBahanLokal",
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

function list_pungutan() {
	$("#target-sec-pungutan").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc27/table_sec_pungutan",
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
