<form id="add-transaksi">
    <div class="row">
        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-6">
            <label>Harga</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Harga Penyerahan / Harga Jual</label>
                <input type="text" name="hargaPenyerahan" value="<?= !empty($master['detail']->HARGA_PENYERAHAN) ? $master['detail']->HARGA_PENYERAHAN : '0.00' ?>" required readonly class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Nilai Penggantian / Jasa</label>
                <input type="text" name="nilaiJasa" value="<?= !empty($master['detail']->NILAI_JASA) ? $master['detail']->NILAI_JASA : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Nilai Uang Muka</label>
                <input name="uangMuka" type="text" value="<?= !empty($master['detail']->UANG_MUKA) ? $master['detail']->UANG_MUKA : '0.00' ?>" required class="form-control format-harga">
            </div>
            <div class="form-group">
                <label>Diskon</label>
                <input type="text" name="diskon" value="<?= !empty($master['detail']->DISKON) ? $master['detail']->DISKON : '0.00' ?>" required class="form-control format-harga">
            </div>
        </div>
        <div class="col-md-6">
            <label>Berat</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Volume (m3)</label>
                <input type="text" name="volume" value="<?= !empty($master['detail']->VOLUME) ? $master['detail']->VOLUME : '0.0000' ?>" required readonly class="form-control format-jumlah">
            </div>
            <div class="form-group">
                <label>Berat Kotor (KGM)</label>
                <input type="text" name="bruto" value="<?= !empty($master['detail']->BRUTO) ? $master['detail']->BRUTO : '0.0000' ?>" required class="form-control format-jumlah">
            </div>
            <div class="form-group">
                <label>Berat Bersih (KGM)</label>
                <input type="text" name="netto" value="<?= !empty($master['detail']->NETTO) ? $master['detail']->NETTO : '0.0000' ?>" required readonly class="form-control format-jumlah">
            </div>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>