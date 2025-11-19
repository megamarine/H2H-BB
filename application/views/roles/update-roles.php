<div class="form-group">
    <label>Nama Roles</label>
    <input style="text-transform: uppercase;" autocomplete="off" name="nama_role" type="text" value="<?= $update->NAMA_ROLE ?>" class="form-control" placeholder="nama role" required>
</div>
<div class="form-group">
    <label>Roles Akses</label>
    <?php
    $centang = explode(',', $update->ROLE_AKSES);
    ?>
    <div class="row">
        <div class="col-md-3">
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1", $centang) ? "checked" : '' ?> value="1" /> 1. Dokumen Pabean
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1.1", $centang) ? "checked" : '' ?> value="1.1" /> 1.1. BC 2.3
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1.2", $centang) ? "checked" : '' ?> value="1.2" /> 1.2. BC 2.5
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1.3", $centang) ? "checked" : '' ?> value="1.3" /> 1.3. BC 2.6.1
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1.4", $centang) ? "checked" : '' ?> value="1.4" /> 1.4. BC 2.6.2
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1.5", $centang) ? "checked" : '' ?> value="1.5" /> 1.5. BC 2.7
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1.6", $centang) ? "checked" : '' ?> value="1.6" /> 1.6. BC 4.0
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("1.7", $centang) ? "checked" : '' ?> value="1.7" /> 1.7. BC 4.1
            </div>
        </div>
        <div class="col-md-3">
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("2", $centang) ? "checked" : '' ?> value="2" /> 2. Referensi
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("2.1", $centang) ? "checked" : '' ?> value="2.1" /> 2.1. Kantor Pabean
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("2.2", $centang) ? "checked" : '' ?> value="2.2" /> 2.2. Jenis TPB
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("2.3", $centang) ? "checked" : '' ?> value="2.3" /> 2.3. Jenis Dokumen
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("2.4", $centang) ? "checked" : '' ?> value="2.4" /> 2.4. Tujuan Pengiriman
            </div>
        </div>
        <div class="col-md-3">
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("3", $centang) ? "checked" : '' ?> value="3" /> 3. Settings
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("3.1", $centang) ? "checked" : '' ?> value="3.1" /> 3.1. Nomor Aju
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("3.2", $centang) ? "checked" : '' ?> value="3.2" /> 3.2. Users
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("3.3", $centang) ? "checked" : '' ?> value="3.3" /> 3.3. Kantor
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("3.4", $centang) ? "checked" : '' ?> value="3.4" /> 3.4. Vendor
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("3.5", $centang) ? "checked" : '' ?> value="3.5" /> 3.5. Roles
            </div>
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("3.6", $centang) ? "checked" : '' ?> value="3.6" /> 3.6. Barang
            </div>
        </div>
        <div class="col-md-3">
            <div class="col-md-12" style="padding-top: 10px">
                <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" <?= in_array("4", $centang) ? "checked" : '' ?> value="4" /> 4. Report Excell
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">