<form id="add-pungutan">
    <div class="row">
        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-4">
            <label>Lokasi Bayar</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Cara Bayar</label>
                <input type="hidden" class="form-control" name="nomorAju" value="<?= $nomoraju ?>">
                <input type="text" name="" value="BANK" required readonly class="form-control">
            </div>
        </div>
        <div class="col-md-4">
            <label>Wajib Bayar</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Wajib Bayar</label>
                <select name="kodePembayar" id="" class="form-control custom-select2" data-placeholder='' required>
                    <option value="">PILIH WAJIB BAYAR</option>
                    <?php
                    foreach ($master['entitas'] as $key => $value) : ?>
                        <option <?= $master['detail']->KODE_PEMBAYAR == $value->KODE_ENTITAS ? 'selected' : '' ?> value="<?= $value->KODE_ENTITAS ?>"><?= $value->KODE_ENTITAS . ' - ' . $value->NOMOR_IDENTITAS ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <label>Bukti Bayar</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nomor Bukti Bayar</label>
                <input type="text" name="nomorBuktiBayar" value="<?= !empty($master['detail']->NOMOR_BUKTI_BAYAR) ? $master['detail']->NOMOR_BUKTI_BAYAR : '' ?>" required class="form-control">
            </div>
            <div class="form-group">
                <label>Tanggal Bukti Bayar</label>
                <input type="date" name="tanggalBuktiBayar" value="<?= !empty($master['detail']->TANGGAL_BUKTI_BAYAR) ? $master['detail']->TANGGAL_BUKTI_BAYAR : '0.00' ?>" class="form-control" autocomplete="" required="">
            </div>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>