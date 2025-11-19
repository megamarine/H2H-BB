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

	$(".modal-select2").select2({
		dropdownParent: $("#exampleModal"),
	});

	$(".kemasan-select2").select2({
		dropdownParent: $("#kemasanModal"),
	});

	$(".kontainer-select2").select2({
		dropdownParent: $("#kontainerModal"),
	});

	$(".select2-barang").select2({
		minimumInputLength: 2,
		allowClear: true,
		placeholder: "Pilih Barang",
		dropdownParent: $("#exampleModal"),
		ajax: {
			url: base_url + "Bc40/dataBarang/",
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

	$("#target-list-doc").on("click", ".detail-status", function (e) {
		$("#target-status").html(
			"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
		);
		var id = $(this).data("id");
		$.ajax({
			url: base_url + "Bc40/detailStatus/",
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
				url: base_url + "Bc40/copyDok/",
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
				url: base_url + "Bc40/newAju/",
				type: "post",
				dataType: "json",
				data: {
					id: id,
				},
				success: function (data) {
					if (data.status) {
						notifikasi("success", data.message);
						setTimeout(function () {
							window.location = base_url + "Bc40";
						}, 2000);
					} else {
						notifikasi("error", data.message);
					}
				},
			});
		}
	});

	$("#add-header").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc40/addHeader/",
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

		let indexMatch = $(e.target).attr("name").match(/\[(\d+)\]/);
		if (!indexMatch) return; // jika tidak cocok, keluar
		let index = indexMatch[1];

		$.ajax({
			url: base_url + "Bc40/autoFillVendor/",
			type: "post",
			dataType: "json",
			data: {
				id: id,
			},
			success: function (data) {
				let npwp = data.NPWP.replace(/\D/g, "");
				let kodeJenis = "";

				if (npwp.length === 15) {
					kodeJenis = "5";
				} else if (npwp.length === 16) {
					kodeJenis = "6";
				}

				// Tambahkan 6 nol jika NPWP 16 digit
				let nomorIdentitas = npwp;
				if (npwp.length === 16) {
					nomorIdentitas += "000000";
				}

				$(".autofill-vendor-name").val(data.NAMA_VENDOR);
				// $(".autofill-vendor-npwp").val(data.NPWP);
				$(".autofill-vendor-alamat").val(data.ALAMAT_VENDOR);
				$(".autofill-vendor-typefp").val(data.TYPE_FP);
				// $(`input[name="namaVendor[${index}]"]`).val(data.NAMA_VENDOR);
				$(`input[name="kodeJenisIdentitas[${index}]"]`).val(kodeJenis);
				$(`input[name="nomorIdentitas[${index}]"]`).val(nomorIdentitas);
				// $(`input[name="alamatVendor[${index}]"]`).val(data.ALAMAT_VENDOR);

				if (npwp.length === 16) {
					$("#pengirim_barang").text("NPWP / NITKU");
				} else {
					$("#pengirim_barang").text("NPWP");
				}
			},
		});
	});

	$("#add-entitas").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc40/addEntitas/",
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
			url: base_url + "Bc40/addDokumen/",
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
			url: base_url + "Bc40/dataUpdateSecDokumen/",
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
			url: base_url + "Bc40/updateDokumen/",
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
				url: base_url + "Bc40/deleteSecDokumen/",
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
			url: base_url + "Bc40/addPengangkut/",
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
			url: base_url + "Bc40/addKemasan/",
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
			url: base_url + "Bc40/dataUpdateSecKemasan/",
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
			url: base_url + "Bc40/updateKemasan/",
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
				url: base_url + "Bc40/deleteSecKemasan/",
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
			url: base_url + "Bc40/addKontainer/",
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
			url: base_url + "Bc40/dataUpdateSeckontainer/",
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
			url: base_url + "Bc40/updateKontainer/",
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
				url: base_url + "Bc40/deleteSecKontainer/",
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
			url: base_url + "Bc40/addTransaksi/",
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
			url: base_url + "Bc40/autoFillBarang/",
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
				url: base_url + "Bc40/autoFillBarang/",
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
			url: base_url + "Bc40/addBarang/",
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

	$("#target-sec-barang").on("click", ".update-sec-barang", function () {
		var id = $(this).data("id");

		$.ajax({
			url: base_url + "Bc40/dataUpdateSecBarang/",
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
			url: base_url + "Bc40/updateBarang/",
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
				url: base_url + "Bc40/deleteSecBarang/",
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

	$("#target-sec-barang").on("click", ".copy-sec-barang", function () {
		var id = $(this).data("id");

		if (confirm("Yakin Copy Data?")) {
			$.ajax({
				url: base_url + "Bc40/copySecBarang/",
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

	$("#import-barang").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: base_url + "Bc40/importExcellBarang/",
			type: "post",
			dataType: "json",
			data: new FormData(this),
			cache: false,
			contentType: false,
			processData: false,
			success: function (data) {
				if (data.status) {
					notifikasi("success", data.message);
					$("#import-barang").trigger("reset");
					$("#importModal").modal("hide");
					list_barang();
				} else {
					notifikasi("error", data.message);
				}
			},
		});
	});

	$("#update-pungutan").click(function () {
		$.ajax({
			url: base_url + "Bc40/updatePungutan/",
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
			url: base_url + "Bc40/addPernyataan/",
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
				url: base_url + "Bc40/sendDokumen/",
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

	$("#target-list-doc").on("click", ".hapus-dokumen", function (e) {
		var id = $(this).data("id");

		if (confirm("Yakin Hapus Data?")) {
			$.ajax({
				url: base_url + "Bc40/hapusDok/",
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
		url: base_url + "Bc40/tableListDoc",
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
		url: base_url + "Bc40/table_sec_dokumen",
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
		url: base_url + "Bc40/table_sec_kemasan",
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
		url: base_url + "Bc40/table_sec_kontainer",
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
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc40/table_sec_barang",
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

function list_pungutan() {
	$("#target-sec-pungutan").html(
		"<center><i class='fa fa-spinner fa-4x fa-pulse animated' style='color: Dodgerblue;'></i></center>"
	);

	$.ajax({
		url: base_url + "Bc40/table_sec_pungutan",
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
