<div class="row">
    <input type="hidden" value="<?= $list->ID ?>" name="id">
    <input type="hidden" value="<?= $list->NOMOR_AJU ?>" name="nomoraju">
    <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
        <label>Jenis</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Ref Barang</label>
            <select name="idRefBarang" style="width: 100%;" class="form-control select2-updatebarang auto-fill-barang" data-placeholder="">
                <option selected value="<?= empty($opt_ref_barang) ? null : $opt_ref_barang->ID ?>"><?= empty($opt_ref_barang) ? null : $opt_ref_barang->KODE_BARANG . ' - ' . strtoupper($opt_ref_barang->NAMA_BARANG) ?></option>
            </select>
        </div>
        <div class="form-group">
            <label>HS</label>
            <input style="text-transform: uppercase;" type="text" name="hs" value="<?= $list->HS ?>" class="form-control  autofill-updatebarang-hs" required>
        </div>
        <div class="form-group">
            <label>Kode Barang</label>
            <input style="text-transform: uppercase;" name="kodeBarang" value="<?= $list->KODE_BARANG ?>" type="text" class="form-control autofill-updatebarang-kode" placeholder="Kode" required>
        </div>
        <div class="form-group">
            <label>Uraian</label>
            <textarea style="text-transform: uppercase;" name="uraian" id="" cols="30" rows="3" class="form-control autofill-updatebarang-uraian" placeholder="Uraian" required><?= $list->URAIAN ?></textarea>
        </div>
        <div class="form-group">
            <label>Merek</label>
            <input style="text-transform: uppercase;" type="text" name="merek" class="form-control" value="<?= $list->MEREK ?>" placeholder="Merek">
        </div>
        <div class="form-group">
            <label>Tipe</label>
            <input style="text-transform: uppercase;" type="text" name="tipe" class="form-control" value="<?= $list->TIPE ?>" placeholder="Tipe">
        </div>
        <div class="form-group">
            <label>Ukuran</label>
            <input style="text-transform: uppercase;" type="text" name="ukuran" value="<?= $list->UKURAN ?>" class="form-control" placeholder="Ukuran">
        </div>
        <div class="form-group">
            <label>Spesifikasi Lain</label>
            <input style="text-transform: uppercase;" type="text" name="spesifikasiLain" value="<?= $list->SPESIFIKASI_LAIN ?>" class="form-control autofill-updatebarang-spesifikasi" placeholder="Spesifikasi Lain">
        </div>
    </div>
    <div class="col-md-8" style="border: 1px solid #e9ecef; border-top: none;">
        <div class="row">
            <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none;border-left: none;">
                <label>Keterangan Lain</label>
                <hr style="border: 1px solid grey;">
                <div class="form-group">
                    <label>Penggunaan</label>
                    <select name="kodeGunaBarang" style="width: 100%;" class="form-control modalupdate-select2" data-placeholder="Pilih Penggunaan" required>
                        <option value=""></option>
                        <?php
                        foreach ($ref_kode_guna as $key => $value) : ?>
                            <option <?= $value->KODE_GUNA == $list->KODE_GUNA_BARANG ? 'selected' : '' ?> value="<?= $value->KODE_GUNA ?>"><?= $value->KODE_GUNA . ' - ' . strtoupper($value->URAIAN_GUNA) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kategori Barang</label>
                    <select name="kodeKategoriBarang" style="width: 100%;" class="form-control modalupdate-select2" data-placeholder="Pilih Kategori Barang" required>
                        <option value=""></option>
                        <?php
                        foreach ($ref_kategori_barangbc25 as $key => $value) : ?>
                            <option <?= $value->KODE_KATEGORI == $list->KODE_KATEGORI_BARANG ? 'selected' : '' ?> value="<?= $value->KODE_KATEGORI ?>"><?= $value->KODE_KATEGORI . ' - ' . strtoupper($value->URAIAN_KATEGORI) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kondisi Barang</label>
                    <select name="kodeKondisiBarang" style="width: 100%;" class="form-control modalupdate-select2" data-placeholder="Pilih Kondisi" required>
                        <option value=""></option>
                        <option <?= $list->KODE_KONDISI_BARANG == 1 ? 'selected' : '' ?> value="1">1 - TIDAK RUSAK</option>
                        <option <?= $list->KODE_KONDISI_BARANG == 2 ? 'selected' : '' ?> value="2">2 - RUSAK</option>
                    </select>
                </div>
                <div class="form-check">
                    <label>Jangka Waktu</label><br>
                    <label class="form-check-label">
                        <input class="form-check-input" <?= !empty($list->FLAG_4_TAHUN) ? 'checked' : ''  ?> type="checkbox" name="flag4Tahun" value="1">
                        <span class="form-check-sign">> 4 Tahun</span>
                    </label>
                </div>
                <div class="form-group">
                    <label>Cara Perhitungan</label>
                    <select name="kodePerhitungan" style="width: 100%;" class="form-control modalupdate-select2" data-placeholder="Pilih Perhitungan" required>
                        <option value=""></option>
                        <option <?= $list->KODE_PERHITUNGAN == 0 ? 'selected' : '' ?> value="0">0 - HARGA PEMASUKAN</option>
                        <option <?= $list->KODE_PERHITUNGAN == 1 ? 'selected' : '' ?> value="1">1 - HARGA PENYERAHAN</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none;border-left: none;">
                <label>Jumlah & Berat</label>
                <hr style="border: 1px solid grey;">
                <div class="form-group">
                    <label>Satuan</label>
                    <div class="row">
                        <div class="col-md-6">
                            <input name="jumlahSatuan" value="<?= $list->JUMLAH_SATUAN ?>" type="text" class="form-control format-jumlah" placeholder="Nominal Satuan" required>
                        </div>
                        <div class="col-md-6">
                            <select name="kodeSatuan" style="width: 100%;" class="form-control modalupdate-select2" data-placeholder="Pilih Satuan" required>
                                <option value=""></option>
                                <?php
                                foreach ($ref_satuan as $key => $value) : ?>
                                    <option <?= $list->KODE_SATUAN == $value->KODE_SATUAN ? 'selected' : '' ?> value="<?= $value->KODE_SATUAN ?>"><?= $value->KODE_SATUAN . ' - ' . $value->URAIAN_SATUAN ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Kemasaan</label>
                    <div class="row">
                        <div class="col-md-6">
                            <input name="jumlahKemasan" value="<?= $list->JUMLAH_KEMASAN ?>" type="text" class="form-control format-jumlah" placeholder="Nominal Kemasan" required>
                        </div>
                        <div class="col-md-6">
                            <select name="kodeKemasan" style="width: 100%;" class="form-control modalupdate-select2" data-placeholder="Pilih Kemasan" required>
                                <option value=""></option>
                                <?php
                                foreach ($ref_kemasan as $key => $value) : ?>
                                    <option <?= $list->KODE_KEMASAN == $value->KODE_KEMASAN ? 'selected' : '' ?> value="<?= $value->KODE_KEMASAN ?>"><?= $value->KODE_KEMASAN . ' - ' . $value->URAIAN_KEMASAN ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Berat Bersih (Kg)</label>
                    <input type="text" name="netto" value="<?= $list->NETTO ?>" class="form-control format-jumlah" placeholder="Berat Bersih" required>
                </div>
            </div>
            <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none; padding-top: 10px;">
                <label>Harga</label>
                <hr style="border: 1px solid grey;">
                <div class="form-group">
                    <label>Nilai Cif</label>
                    <input type="text" name="cif" class="form-control" onkeyup="formatangka(this)" value="<?= number_format($list->CIF, 2) ?>" placeholder="Nilai Cif" required>
                </div>
                <div class="form-group">
                    <label>Nilai Pabean</label>
                    <input type="text" name="" class="form-control" onkeyup="formatangka(this)" value="0" placeholder="Nilai Pabean" required>
                </div>
                <div class="form-group">
                    <label>Harga Penyerahan / Harga Jual</label>
                    <input type="text" name="hargaPenyerahan" value="<?= number_format($list->HARGA_PENYERAHAN, 2) ?>" class="form-control" onkeyup="formatangka(this)" placeholder="Harga Penyerahan / Harga Jual" required>
                </div>
            </div>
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
                    <select name="kodePungutan[bm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                        <option value=""></option>
                        <option <?= !empty($bm) && $bm->KODE_PUNGUTAN == 'BM' ? 'selected' : '' ?> value="BM">BM</option>
                        <option <?= !empty($bm) && $bm->KODE_PUNGUTAN == 'BMKITE' ? 'selected' : '' ?> value="BMKITE">BMKITE</option>
                    </select>
                </td>
                <td style="width: 20%;">
                    <select name="kodeTarif[bm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                        <option value=""></option>
                        <option <?= !empty($bm) && $bm->KODE_TARIF == '1' ? 'selected' : '' ?> value="1">ADVALORUM</option>
                        <option <?= !empty($bm) && $bm->KODE_TARIF == '2' ? 'selected' : '' ?> value="2">SPESIFIK</option>
                    </select>
                </td>
                <td style="width: 20%;">
                    <input type="text" name="tarif[bm]" value="<?= !empty($bm) ? $bm->TARIF : '' ?>" class="form-control format-harga" placeholder="11">
                </td>
                <td style="width: 20%;">
                    <select name="kodeFasilitas[bm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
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
                        <select name="kodeFasilitas[ppn]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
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
                        <select name="kodeFasilitas[ppnbm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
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
                        <select name="kodeFasilitas[pph]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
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
    $('.modalupdate-select2').select2({
        allowClear: true,
        dropdownParent: $('#updateModal'),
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

    $(".select2-updatebarang").select2({
        minimumInputLength: 2,
        allowClear: true,
        placeholder: "Pilih Barang",
        dropdownParent: $("#updateModal"),
        ajax: {
            url: base_url + "Bc25/dataBarang/",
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
</script>