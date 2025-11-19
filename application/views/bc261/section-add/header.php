<form id="add-header">
    <div class="row">
        <div class="col-md-4">
            <label>Nomor Pengajuan</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nomor Pengajuan</label>
                <input type="email" class="form-control" name="nomorAju" value="<?= $nomoraju ?>" placeholder="Nomor Pengajuan" readonly>
            </div>
            <div class="form-group">
                <label>No. Order</label>
                <input type="text" class="form-control" name="salesOrder" value="<?= !empty($master['detail']) ? $master['detail']->SALES_ORDER : '' ?>" placeholder="No. Order">
            </div>
        </div>
        <div class="col-md-4">
            <label>Kantor Pabean</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Kantor Pabean</label>
                <select name="kodeKantor" class="form-control custom-select2" required>
                    <option value="">PILIH KODE KANTOR</option>
                    <?php
                    foreach ($master['kantor'] as $key => $value) : ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_KANTOR == $value->KODE_KANTOR ? 'selected' : '' ?> value="<?= $value->KODE_KANTOR ?>"><?= $value->KODE_KANTOR . ' - ' . $value->URAIAN_KANTOR ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <label>Keterangan Lain</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Tujuan Pengiriman</label>
                <select name="kodeTujuanPengiriman" class="form-control custom-select2" required>
                    <option value="">PILIH TUJUAN PENGIRIMAN</option>
                    <?php
                    foreach ($master['tujuan_pengiriman'] as $key => $value) : ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_TUJUAN_PENGIRIMAN == $value->KODE_TUJUAN_PENGIRIMAN ? 'selected' : '' ?> value="<?= $value->KODE_TUJUAN_PENGIRIMAN ?>"><?= $value->KODE_TUJUAN_PENGIRIMAN . ' - ' . $value->URAIAN_TUJUAN_PENGIRIMAN ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>