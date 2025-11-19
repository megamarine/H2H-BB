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
                <input type="text" class="form-control" name="salesOrder" value="<?= !empty($master['detail']) ? $master['detail']->SALES_ORDER : '' ?>" placeholder="No. Order" required>
            </div>
        </div>
        <div class="col-md-4">
            <label>Kantor Pabean</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Pelabuhan Bongkar</label>
                <select name="kodePelabuhanBongkar" class="form-control custom-select2" required>
                    <option value="">PILIH KODE PELABUHAN BONGKAR</option>
                    <?php
                    foreach ($master['pelabuhan'] as $key => $value) : ?>
                        <?php
                        if (empty($value->KODE_KANTOR)) {
                            continue;
                        }
                        ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_PELABUHAN_BONGKAR == $value->KODE_PELABUHAN ? 'selected' : '' ?> value="<?= $value->KODE_PELABUHAN ?>"><?= $value->KODE_PELABUHAN . ' - ' . strtoupper($value->URAIAN_PELABUHAN) ?></option>
                    <?php endforeach ?>
                </select>
                <label>Kantor Pabean Bongkar</label>
                <select name="kodeKantorBongkar" class="form-control custom-select2" required>
                    <option value="">PILIH KODE KANTOR BONGKAR</option>
                    <?php
                    foreach ($master['kantor'] as $key => $value) : ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_KANTOR_BONGKAR == $value->KODE_KANTOR ? 'selected' : '' ?> value="<?= $value->KODE_KANTOR ?>"><?= $value->KODE_KANTOR . ' - ' . $value->URAIAN_KANTOR ?></option>
                    <?php endforeach ?>
                </select>
                <label>Kantor Pabean Pengawasan</label>
                <select name="kodeKantor" class="form-control custom-select2" required>
                    <option value="">PILIH KODE KANTOR PENGAWASAN</option>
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
                <label>Tujuan</label>
                <select name="kodeTujuanTpb" class="form-control custom-select2" required>
                    <option value="">PILIH TUJUAN TPB</option>
                    <?php
                    foreach ($master['jenis_tpb'] as $key => $value) : ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_TUJUAN_TPB == $value->KODE_JENIS_TPB ? 'selected' : '' ?> value="<?= $value->KODE_JENIS_TPB ?>"><?= $value->KODE_JENIS_TPB . ' - ' . $value->URAIAN_JENIS_TPB ?></option>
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