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
            <input style="text-transform: uppercase;" type="text" name="hs" value="<?= $list->HS ?>" class="form-control autofill-updatebarang-hs" required>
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
                <label>Jumlah & Kemasan</label>
                <hr style="border: 1px solid grey;">
                <div class="form-group">
                    <label>Satuan</label>
                    <div class="row">
                        <div class="col-md-6">
                            <input name="jumlahSatuan" value="<?= $list->JUMLAH_SATUAN ?>" type="text" class="form-control format-jumlah" placeholder="Nominal Satuan" required>
                        </div>
                        <div class="col-md-6">
                            <select name="kodeSatuan" style="width: 100%;" class="form-control  modal-updateselect2" data-placeholder="Pilih Satuan" required>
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
                    <label>Kemasan</label>
                    <div class="row">
                        <div class="col-md-6">
                            <input name="jumlahKemasan" value="<?= $list->JUMLAH_KEMASAN ?>" type="number" class="form-control" placeholder="Jumlah Kemasan" required>
                        </div>
                        <div class="col-md-6">
                            <select name="kodeKemasan" style="width: 100%;" class="form-control  modal-updateselect2" data-placeholder="Pilih Kemasan" required>
                                <option value=""></option>
                                <?php
                                foreach ($ref_kemasan as $key => $value) : ?>
                                    <option <?= $list->KODE_KEMASAN == $value->KODE_KEMASAN ? 'selected' : '' ?> value="<?= $value->KODE_KEMASAN ?>"><?= $value->KODE_KEMASAN . ' - ' . strtoupper($value->URAIAN_KEMASAN) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Volume (M3)</label>
                    <input type="text" name="volume" value="<?= $list->VOLUME ?>" class="form-control format-jumlah" placeholder="Volume" required>
                </div>
                <div class="form-group">
                    <label>Berat Bersih (Kg)</label>
                    <input type="text" name="netto" value="<?= $list->NETTO ?>" class="form-control format-jumlah" placeholder="Berat Bersih" required>
                </div>
            </div>
            <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none;">
                <label>Harga</label>
                <hr style="border: 1px solid grey;">
                <div class="form-group">
                    <label>Harga Penyerahan / Harga Jual</label>
                    <input type="text" name="hargaPenyerahan" value="<?= number_format($list->HARGA_PENYERAHAN, 2) ?>" class="form-control" onkeyup="formatangka(this)" placeholder="Harga Penyerahan / Harga Jual" required>
                </div>
                <div class="form-group">
                    <label>Nilai Penggantian / Nilai Jasa</label>
                    <input type="text" name="nilaiJasa" value="<?= number_format($list->NILAI_JASA, 2) ?>" class="form-control" onkeyup="formatangka(this)" placeholder="Nilai Penggantian / Nilai Jasa">
                </div>
                <div class="form-group">
                    <label>Diskon</label>
                    <input type="text" name="diskon" value="<?= number_format($list->DISKON, 2) ?>" class="form-control" onkeyup="formatangka(this)" placeholder="Diskon">
                </div>
            </div>
            <div class="col-md-12" style="border: 1px solid #e9ecef;border-left: none; padding-top: 15px;">
                <label>Pungutan</label>
                <hr style="border: 1px solid grey;">
                <div class="form-group">
                    <label>PPN (%)</label>
                    <div class="row">
                        <div class="col-md-4">
                            <input type="hidden" value="PPN" name="kodePungutan">
                            <input type="hidden" value="1" name="kodeTarif">
                            <input type="number" name="tarif" value="<?= $listTarif->TARIF ?>" class="form-control" placeholder="11" required>
                        </div>
                        <div class="col-md-4">
                            <select name="kodeFasilitas" style="width: 100%;" class="form-control  modal-updateselect2" data-placeholder="Pilih Fasilitas" required>
                                <option value=""></option>
                                <?php
                                foreach ($ref_tarif_fasilitas as $key => $value) : ?>
                                    <option <?= $listTarif->KODE_FASILITAS == $value->KODE_FASILITAS ? 'selected' : '' ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" name="tarifFasilitas" value="<?= $listTarif->TARIF_FASILITAS ?>" class="form-control" placeholder="100" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('.modal-updateselect2').select2({
        dropdownParent: $('#updateModal'),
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
            url: base_url + "Bc40/dataBarang/",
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