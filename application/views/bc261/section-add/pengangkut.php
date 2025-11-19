<form id="add-pengangkut">
    <input type="hidden" name="nomoraju" value="<?= $nomoraju ?>">
    <div class="col-md-12">
        <label>Pengangkutan</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Cara Pengangkutan</label>
            <select name="kodeCaraAngkut" class="form-control custom-select2" data-placeholder='' required>
                <option value="">PILIH CARA PENGANGKUTAN</option>
                <?php
                foreach ($master['ref_cara_angkut'] as $key => $value) : ?>
                    <option <?= !empty($master['pengangkut']) && $master['pengangkut']->KODE_CARA_ANGKUT == $value->KODE_CARA_ANGKUT ? 'selected' : '' ?> value="<?= $value->KODE_CARA_ANGKUT ?>"><?= $value->KODE_CARA_ANGKUT . ' - ' . $value->URAIAN_CARA_ANGKUT ?></option>
                <?php endforeach ?>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <br>
        <br>
        <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
    </div>
</form>