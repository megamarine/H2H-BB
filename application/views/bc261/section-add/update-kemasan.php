<div class="row">
    <input type="hidden" name="id" value="<?= $list->ID ?>">
    <div class="col-md-12">
        <div class="form-group">
            <label>Jumlah Kemasan</label>
            <input type="text" name="jumlahKemasan" value="<?= $list->JUMLAH_KEMASAN ?>" class="form-control" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Jenis Kemasan</label>
            <select name="jenisKemasan" style="width: 100%;" class="form-control kemasanupdate-select2" data-placeholder="Pilih Jenis Kemasan" required>
                <option value=""></option>
                <?php
                foreach ($ref_kemasan as $key => $value) : ?>
                    <option <?= $list->KODE_KEMASAN == $value->KODE_KEMASAN ? 'selected' : '' ?> value="<?= $value->KODE_KEMASAN ?>"><?= $value->KODE_KEMASAN . ' - ' . $value->URAIAN_KEMASAN ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Merek Kemasan</label>
            <input type="text" name="merekKemasan" value="<?= $list->MEREK ?>" class="form-control" required>
        </div>
    </div>
</div>

<script>
    $(".kemasanupdate-select2").select2({
        dropdownParent: $("#updateModalkemasan"),
    });
</script>