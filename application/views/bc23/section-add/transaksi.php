<form id="add-transaksi">
    <div class="row">
        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-4">
            <label>Harga</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Valuta</label>
                <select name="valuta" id="valuta" class="form-control custom-select2" data-placeholder='' required>
                    <option value="">PILIH VALUTA</option>
                    <?php
                    foreach ($master['ref_valuta'] as $key => $value) : ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_VALUTA == $value->KODE_VALUTA ? 'selected' : '' ?> value="<?= $value->KODE_VALUTA ?>"><?= $value->KODE_VALUTA . ' - ' . $value->URAIAN_VALUTA ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label>NDPBM</label>
                <div class="row">
                    <div class="col-md-9">
                        <input type="text" id="ndpbm" name="ndpbm" value="<?= !empty($master['detail']->NDPBM) ? $master['detail']->NDPBM : '0.0000' ?>" required class="form-control format-jumlah">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-sm btn-primary" id="get-valuta" type="button" <?= user()->API_ACCESS == 1 ? '' : 'disabled' ?>>Get Kurs</button>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Harga Barang</label>
                <div class="row">
                    <div class="col-md-6">
                        <select name="kodeIncoterm" class="form-control custom-select2" data-placeholder='PILIH HARGA' required>
                            <option value="">PILIH HARGA</option>
                            <?php
                            foreach ($master['ref_harga'] as $key => $value) : ?>
                                <option <?= !empty($master['detail']) && $master['detail']->KODE_INCOTERM == $value->KODE_HARGA ? 'selected' : '' ?> value="<?= $value->KODE_HARGA ?>"><?= $value->KODE_HARGA . ' - ' . strtoupper($value->URAIAN_HARGA) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="nilaiBarang" value="<?= !empty($master['detail']->NILAI_BARANG) ? $master['detail']->NILAI_BARANG : '0.00' ?>" class="form-control format-harga">
                    </div>
                </div>

            </div>
            <div class="form-group">
                <label>Nilai CIF</label>
                <input type="text" name="cif" value="<?= !empty($master['detail']->CIF) ? $master['detail']->CIF : '0.00' ?>" class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Nilai Pabean</label>
                <input name="nilaiPabean" type="text" value="0.00" class="form-control format-harga">
            </div>
        </div>
        <div class="col-md-4">
            <label>Harga Lainnya</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Biaya Penambah</label>
                <input name="biayaTambahan" type="text" value="<?= !empty($master['detail']->BIAYA_TAMBAHAN) ? $master['detail']->BIAYA_TAMBAHAN : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Biaya Pengurang</label>
                <input name="biayaPengurang" type="text" value="<?= !empty($master['detail']->BIAYA_PENGURANG) ? $master['detail']->BIAYA_PENGURANG : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>FOB</label>
                <input type="text" name="fob" value="<?= !empty($master['detail']->FOB) ? $master['detail']->FOB : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Freight</label>
                <input type="text" name="freight" value="<?= !empty($master['detail']->FREIGHT) ? $master['detail']->FREIGHT : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Asuransi</label>
                <div class="row">
                    <div class="col-md-6">
                        <select name="kodeAsuransi" class="form-control custom-select2" data-placeholder='PILIH ASURANSI' required>
                            <option value="">PILIH ASURANSI</option>
                            <?php
                            foreach ($master['ref_asuransi'] as $key => $value) : ?>
                                <option <?= !empty($master['detail']) && $master['detail']->KODE_ASURANSI == $value->KODE_ASURANSI ? 'selected' : '' ?> value="<?= $value->KODE_ASURANSI ?>"><?= $value->KODE_ASURANSI . ' - ' . strtoupper($value->URAIAN_ASURANSI) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="asuransi" value="<?= !empty($master['detail']->ASURANSI) ? $master['detail']->ASURANSI : '0.00' ?>" required class="form-control format-harga">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <label>Berat</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Berat Kotor (KGM)</label>
                <input type="text" name="bruto" value="<?= !empty($master['detail']->BRUTO) ? $master['detail']->BRUTO : '0.0000' ?>" required class="form-control format-jumlah">
            </div>
            <div class="form-group">
                <label>Berat Bersih (KGM)</label>
                <input type="text" name="netto" value="<?= !empty($master['detail']->NETTO) ? $master['detail']->NETTO : '0.0000' ?>" class="form-control format-jumlah">
            </div>
            <label style="padding-top: 10px;">Keterangan Pajak</label>
            <hr style="border: 1px solid grey;">
            <select name="kodeKenaPajak" class="form-control custom-select2" data-placeholder='' required>
                <option value="">PILIH KODE KENA PAJAK</option>
                <option <?= !empty($master['detail']) && $master['detail']->KODE_KENA_PAJAK == '1' ? 'selected' : '' ?> value="1">1 - PEMBELIAN BKP</option>
                <option <?= !empty($master['detail']) && $master['detail']->KODE_KENA_PAJAK == '2' ? 'selected' : '' ?> value="2">2 - PENERIMA JASA BKP</option>
            </select>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>