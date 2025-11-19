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
                <label>Nilai CIF</label>
                <input type="text" name="cif" value="<?= !empty($master['detail']->CIF) ? $master['detail']->CIF : '0.00' ?>" class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Nilai Pabean</label>
                <input name="nilaiPabean" type="text" value="0.00" readonly class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Harga Penyerahan / Harga Jual / Harga Barang</label>
                <input type="text" name="hargaPenyerahan" value="<?= !empty($master['detail']->HARGA_PENYERAHAN) ? $master['detail']->HARGA_PENYERAHAN : '0.00' ?>" readonly class="form-control format-harga">
            </div>
        </div>
        <div class="col-md-4">
            <label>Data Untuk Keperluan Pajak</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nilai Uang Muka</label>
                <input name="uangMuka" type="text" value="<?= !empty($master['detail']->UANG_MUKA) ? $master['detail']->UANG_MUKA : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Diskon</label>
                <input type="text" name="diskon" value="<?= !empty($master['detail']->DISKON) ? $master['detail']->DISKON : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Dasar Pengenaan Pajak</label>
                <input type="text" name="hargaPenyerahan" value="<?= !empty($master['detail']->DASAR_PENGENAAN_PAJAK) ? $master['detail']->DASAR_PENGENAAN_PAJAK : '0.00' ?>" required readonly class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>PPN Yang Dipungut (Tarif & Nilai)</label>
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="tarifPpnPajak" value="<?= !empty($master['detail']->TARIF_PPN_PAJAK) ? $master['detail']->TARIF_PPN_PAJAK : '11.00' ?>" required class="form-control format-harga">
                    </div>
                    <div class="col-md-8">
                        <input type="text" name="ppnPajak" value="<?= !empty($master['detail']->PPN_PAJAK) ? $master['detail']->PPN_PAJAK : '0.00' ?>" required readonly class="form-control format-harga">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>PPnBM Yang Dipungut (Tarif & Nilai)</label>
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="tarifPpnbmPajak" value="<?= !empty($master['detail']->TARIF_PPNBM_PAJAK) ? $master['detail']->TARIF_PPNBM_PAJAK : '0.00' ?>" required class="form-control format-harga">
                    </div>
                    <div class="col-md-8">
                        <input type="text" name="ppnbmPajak" value="<?= !empty($master['detail']->PPNBM_PAJAK) ? $master['detail']->PPNBM_PAJAK : '0.00' ?>" required readonly class="form-control format-harga">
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
                <input type="text" name="netto" value="<?= !empty($master['detail']->NETTO) ? $master['detail']->NETTO : '0.0000' ?>" readonly class="form-control format-jumlah">
            </div>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>