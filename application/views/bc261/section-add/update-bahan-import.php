<div class="row">
    <input type="hidden" name="id" value="<?= $list->ID ?>">
    <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
        <label>Dokumen Asal</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Kode kantor</label>
            <select name="kodeKantorAsal" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder="">
                <option value="">Pilih Kode Kantor</option>
                <?php
                foreach ($ref_kantor as $key => $value) : ?>
                    <option <?= $list->KODE_KANTOR_ASAL ==   $value->KODE_KANTOR ? 'selected' : '' ?> value="<?= $value->KODE_KANTOR ?>"><?= $value->KODE_KANTOR . ' - ' . $value->URAIAN_KANTOR ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Kode Dokumen Asal</label>
            <select name="kodeDokumenAsal" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder="">
                <option value="">Pilih Kode Kantor</option>
                <option <?= $list->KODE_DOKUMEN_ASAL == '23' ? 'selected' : '' ?> value="23">23</option>
                <option <?= $list->KODE_DOKUMEN_ASAL == '27' ? 'selected' : '' ?> value="27">27</option>
                <option <?= $list->KODE_DOKUMEN_ASAL == '40' ? 'selected' : '' ?> value="40">40</option>
                <option <?= $list->KODE_DOKUMEN_ASAL == '999' ? 'selected' : '' ?> value="999">999</option>
            </select>
        </div>
        <div class="form-group">
            <label>Nomor Daftar Asal</label>
            <input name="nomorDaftarAsal" value="<?= $list->NOMOR_DAFTAR_ASAL ?>" type="text" class="form-control" placeholder="Nomor Daftar Asal" required>
        </div>
        <div class="form-group">
            <label>Tanggal Daftar Asal</label>
            <input name="tanggalDaftarAsal" value="<?= $list->TANGGAL_DAFTAR_ASAL ?>" type="date" class="form-control" placeholder="Tanggal Daftar Asal" required>
        </div>
        <div class="form-group">
            <label>Nomor AJU Asal</label>
            <input name="nomorAjuAsal" value="<?= $list->NOMOR_AJU_ASAL ?>" type="text" class="form-control" placeholder="Nomor Aju Asal" required>
        </div>
        <div class="form-group">
            <label>Seri Barang Asal</label>
            <input name="seriBarangAsal" value="<?= $list->SERI_BARANG_ASAL ?>" type="text" class="form-control" placeholder="Seri Barang Asal" required>
        </div>
    </div>
    <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
        <label>Jenis</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Ref Barang</label>
            <select name="idRefBarang" style="width: 100%;" class="form-control select2-updatebahanimport auto-fill-bahan-import" data-placeholder="">
                <option selected value="<?= empty($opt_ref_barang) ? null : $opt_ref_barang->ID ?>"><?= empty($opt_ref_barang) ? null : $opt_ref_barang->KODE_BARANG . ' - ' . strtoupper($opt_ref_barang->NAMA_BARANG) ?></option>
            </select>
        </div>
        <div class="form-group">
            <label>HS</label>
            <input style="text-transform: uppercase;" type="text" name="hs" value="<?= $list->HS ?>" class="form-control autofill-update-bahan-import-hs" required>
        </div>
        <div class="form-group">
            <label>Kode Barang</label>
            <input style="text-transform: uppercase;" name="kodeBarang" value="<?= $list->KODE_BARANG ?>" type="text" class="form-control autofill-update-bahan-import-kode" placeholder="Kode" required>
        </div>
        <div class="form-group">
            <label>Uraian</label>
            <textarea style="text-transform: uppercase;" name="uraian" id="" cols="30" rows="3" class="form-control autofill-update-bahan-import-uraian" placeholder="Uraian" required><?= $list->URAIAN ?></textarea>
        </div>
        <div class="form-group">
            <label>Merek</label>
            <input style="text-transform: uppercase;" type="text" value="<?= $list->MEREK ?>" name="merek" class="form-control" placeholder="Merek">
        </div>
        <div class="form-group">
            <label>Tipe</label>
            <input style="text-transform: uppercase;" type="text" value="<?= $list->TIPE ?>" name="tipe" class="form-control" placeholder="Tipe">
        </div>
        <div class="form-group">
            <label>Ukuran</label>
            <input style="text-transform: uppercase;" type="text" value="<?= $list->UKURAN ?>" name="ukuran" class="form-control" placeholder="Ukuran">
        </div>
        <div class="form-group">
            <label>Spesifikasi Lain</label>
            <input style="text-transform: uppercase;" type="text" value="<?= $list->SPESIFIKASI_LAIN ?>" name="spesifikasiLain" class="form-control autofill-update-bahan-import-spesifikasi" placeholder="Spesifikasi Lain">
        </div>
    </div>
    <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
        <label>Jumlah & Berat</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Satuan</label>
            <div class="row">
                <div class="col-md-6">
                    <input value="<?= $list->JUMLAH_SATUAN ?>" name="jumlahSatuan" type="text" class="form-control format-jumlah" placeholder="Nominal Satuan" required>
                </div>
                <div class="col-md-6">
                    <select name="kodeSatuan" style="width: 100%;" class="form-control  bahanimportupdate-select2" data-placeholder="" required>
                        <option value="">Pilih Satuan</option>
                        <?php
                        foreach ($ref_satuan as $key => $value) : ?>
                            <option <?= $list->KODE_SATUAN ==   $value->KODE_SATUAN ? 'selected' : '' ?> value="<?= $value->KODE_SATUAN ?>"><?= $value->KODE_SATUAN . ' - ' . $value->URAIAN_SATUAN ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <br>
        <br>
        <label>Harga</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Nilai CIF</label>
            <input type="text" name="cif" onkeyup="formatangka(this)" value="<?= number_format($list->CIF, 2) ?>" class="form-control" value="0" placeholder="Nilai CIF">
        </div>
        <div class="form-group">
            <label>CIF Rupiah</label>
            <input type="text" name="cifRupiah" onkeyup="formatangka(this)" value="<?= number_format($list->CIF_RUPIAH, 2) ?>" class="form-control" value="0" placeholder="CIF Rupiah">
        </div>
        <div class="form-group">
            <label>Harga Penyerahan / Harga Jual</label>
            <input type="text" onkeyup="formatangka(this)" value="<?= number_format($list->HARGA_PENYERAHAN, 2) ?>" name="hargaPenyerahan" class="form-control" value="0" placeholder="Harga Penyerahan / Harga Jual" required>
        </div>
        <div class="form-group">
            <label>Harga Perolehan</label>
            <input type="text" onkeyup="formatangka(this)" value="<?= number_format($list->HARGA_PEROLEHAN, 2) ?>" name="hargaPerolehan" class="form-control" value="0" placeholder="Harga Perolehan" required>
        </div>
        <div class="form-group">
            <label>Nilai Penggantian / Nilai Jasa</label>
            <input type="text" onkeyup="formatangka(this)" value="<?= number_format($list->NILAI_JASA, 2) ?>" name="nilaiJasa" class="form-control" value="0" placeholder="Nilai Penggantian / Nilai Jasa" required>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6" style="border: 1px solid #e9ecef;">
        <label>BM</label>
        <?php
        if (!empty($listTarif['BM'])) {
            $bm = $listTarif['BM'][0];
        } elseif (!empty($listTarif['BMKITE'])) {
            $bm = $listTarif['BMKITE'][0];
        } else {
            $bm = [];
        }
        ?>
        <hr style="border: 1px solid grey;">
        <table style="width: 100%;">
            <tr>
                <td style="width: 20%;">
                    <select name="kodePungutan[bm]" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder=" ">
                        <option value=""></option>
                        <option <?= !empty($bm) && $bm->KODE_PUNGUTAN == 'BM' ? 'selected' : '' ?> value="BM">BM</option>
                        <option <?= !empty($bm) && $bm->KODE_PUNGUTAN == 'BMKITE' ? 'selected' : '' ?> value="BMKITE">BMKITE</option>
                    </select>
                </td>
                <td style="width: 20%;">
                    <select name="kodeTarif[bm]" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder=" ">
                        <option value=""></option>
                        <option <?= !empty($bm) && $bm->KODE_TARIF == '1' ? 'selected' : '' ?> value="1">ADVALORUM</option>
                        <option <?= !empty($bm) && $bm->KODE_TARIF == '2' ? 'selected' : '' ?> value="2">SPESIFIK</option>
                    </select>
                </td>
                <td style="width: 20%;">
                    <input type="text" name="tarif[bm]" value="<?= !empty($bm) ? $bm->TARIF : '' ?>" class="form-control format-harga" placeholder="11">
                </td>
                <td style="width: 20%;">
                    <select name="kodeFasilitas[bm]" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder=" ">
                        <option value=""></option>
                        <?php
                        foreach ($ref_tarif_fasilitas as $key => $value) : ?>
                            <option <?= !empty($bm) && $bm->KODE_FASILITAS == $value->KODE_FASILITAS ? 'selected' : '' ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                        <?php endforeach; ?>
                        <option value="NULL">&nbsp;</option>
                    </select>
                </td>
                <td style="width: 20%;">
                    <input type="number" value="<?= !empty($bm) ? $bm->TARIF_FASILITAS : '' ?>" name="tarifFasilitas[bm]" class="form-control format-harga" placeholder="100">
                </td>
            </tr>
            <tr>
                <td colspan="5">
                    <div class="form-check">
                        <label class="form-check-label">
                            <input class="form-check-input" type="checkbox" value="">
                            <span class="form-check-sign">BMT</span>
                        </label>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="5">
                    <div class="form-check">
                        <label class="form-check-label">
                            <input class="form-check-input" type="checkbox" value="">
                            <span class="form-check-sign">Cukai</span>
                        </label>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div class="col-md-6" style="border: 1px solid #e9ecef;">
        <div class="form-group">
            <label>PDRI</label>
            <hr style="border: 1px solid grey;">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 40%;">
                        PPN
                        <?php
                        if (!empty($listTarif['PPN'])) {
                            $ppn = $listTarif['PPN'][0];
                        } else {
                            $ppn = [];
                        }
                        ?>
                        <input type="hidden" value="PPN" name="kodePungutan[ppn]">
                        <input type="hidden" value="1" name="kodeTarif[ppn]">
                    </td>
                    <td>
                        <input type="text" name="tarif[ppn]" value="<?= !empty($ppn) ? $ppn->TARIF : '' ?>" class="form-control format-harga" placeholder="11">
                    </td>
                    <td style="width: 20%;">
                        <select name="kodeFasilitas[ppn]" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder=" ">
                            <option value=""></option>
                            <?php
                            foreach ($ref_tarif_fasilitas as $key => $value) : ?>
                                <option <?= !empty($ppn) && $ppn->KODE_FASILITAS == $value->KODE_FASILITAS ? 'selected' : '' ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                            <?php endforeach; ?>
                            <option value="NULL">&nbsp;</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" value="<?= !empty($ppn) ? $ppn->TARIF_FASILITAS : '' ?>" name="tarifFasilitas[ppn]" class="form-control format-harga" placeholder="100">
                    </td>
                </tr>
                <tr>
                    <td>
                        PPNBM
                        <?php
                        if (!empty($listTarif['PPBM'])) {
                            $ppbm = $listTarif['PPBM'][0];
                        } else {
                            $ppbm = [];
                        }
                        ?>
                        <input type="hidden" value="PPNBM" name="kodePungutan[ppnbm]">
                        <input type="hidden" value="1" name="kodeTarif[ppnbm]">
                    </td>
                    <td>
                        <input type="text" name="tarif[ppnbm]" value="<?= !empty($ppbm) ? $ppbm->TARIF : '' ?>" class="form-control format-harga" placeholder="11">
                    </td>
                    <td>
                        <select name="kodeFasilitas[ppnbm]" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder=" ">
                            <option value=""></option>
                            <?php
                            foreach ($ref_tarif_fasilitas as $key => $value) : ?>
                                <option <?= !empty($ppbm) && $ppbm->KODE_FASILITAS == $value->KODE_FASILITAS ? 'selected' : '' ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                            <?php endforeach; ?>
                            <option value="NULL">&nbsp;</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" value="<?= !empty($ppbm) ? $ppbm->TARIF_FASILITAS : '' ?>" name="tarifFasilitas[ppnbm]" class="form-control format-harga" placeholder="100">
                    </td>
                </tr>
                <tr>
                    <td>
                        PPH
                        <?php
                        if (!empty($listTarif['PPH'])) {
                            $pph = $listTarif['PPH'][0];
                        } else {
                            $pph = [];
                        } ?>
                        <input type="hidden" value="PPH" name="kodePungutan[pph]">
                        <input type="hidden" value="1" name="kodeTarif[pph]">
                    </td>
                    <td>
                        <input type="text" value="<?= !empty($pph) ? $pph->TARIF : '' ?>" name="tarif[pph]" class="form-control format-harga" placeholder="11">
                    </td>
                    <td>
                        <select name="kodeFasilitas[pph]" style="width: 100%;" class="form-control bahanimportupdate-select2" data-placeholder=" ">
                            <option value=""></option>
                            <?php
                            foreach ($ref_tarif_fasilitas as $key => $value) : ?>
                                <option <?= !empty($pph) && $pph->KODE_FASILITAS == $value->KODE_FASILITAS ? 'selected' : '' ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                            <?php endforeach; ?>
                            <option value="NULL">&nbsp;</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" value="<?= !empty($pph) ? $pph->TARIF_FASILITAS : '' ?>" name="tarifFasilitas[pph]" class="form-control format-harga" placeholder="100">
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>


<script>
    $('.bahanimportupdate-select2').select2({
        allowClear: true,
        dropdownParent: $('#updateBahanImportModal'),
        placeholder: function() {
            $(this).data('placeholder');
        }
    });

    $(".format-harga").on('change', function(e) {
        var num = $(this).val();
        var n = Number(num).toFixed(2);
        $(this).val(n);
    });

    $(".format-jumlah").on('change', function(e) {
        var num = $(this).val();
        var n = Number(num).toFixed(4);
        $(this).val(n);
    });

    $(".select2-updatebahanimport").select2({
        minimumInputLength: 2,
        allowClear: true,
        placeholder: "Pilih Barang",
        dropdownParent: $("#updateBahanImportModal"),
        ajax: {
            url: base_url + "Bc25/dataBarangBahan/",
            dataType: "json",
            type: "POST",
            quietMillis: 50,
            data: function(params) {
                var queryParameters = {
                    term: params.term,
                };
                return queryParameters;
            },
            processResults: function(data) {
                return {
                    results: $.map(data, function(item) {
                        return {
                            text: item.tag_value,
                            id: item.tag_id,
                        };
                    }),
                };
            },
        },
    });

    $(".auto-fill-bahan-import").change(function(e) {
        e.preventDefault();
        var id = $(this).val();
        $.ajax({
            url: base_url + "Bc25/autoFillBarang/",
            type: "post",
            dataType: "json",
            data: {
                id: id,
            },
            success: function(data) {
                $(".autofill-update-bahan-import-kode").val(data.KODE_BARANG);
                $(".autofill-update-bahan-import-hs").val(data.KODE_HS);
                $(".autofill-update-bahan-import-uraian").val(data.NAMA_BARANG);
                $(".autofill-update-bahan-import-spesifikasi").val(data.SPESIFIKASI_BARANG);
            },
        });
    });
</script>