<div class="row">
    <input type="hidden" name="id" value="<?= $list->ID ?>">
    <div class="col-md-12">
        <div class="form-group">
            <label>Nomor</label>
            <input type="text" value="<?= $list->NOMOR_KONTAINER ?>" name="nomorKontainer" class="form-control" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Ukuran</label>
            <select name="ukuranKontainer" style="width: 100%;" class="form-control kontainerupdate-select2" required>
                <option value="">Pilih Jenis Kemasan</option>
                <?php
                foreach ($ref_ukuran_kontainer as $key => $value) : ?>
                    <option <?= $list->KODE_UKURAN_KONTAINER == $value->KODE_UKURAN_KONTAINER ? 'selected' : '' ?> value="<?= $value->KODE_UKURAN_KONTAINER ?>"><?= $value->KODE_UKURAN_KONTAINER . ' - ' . $value->URAIAN_UKURAN_KONTAINER ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Jenis</label>
            <select name="jenisKontainer" style="width: 100%;" class="form-control kontainerupdate-select2" required>
                <option value="">Pilih Jenis Kemasan</option>
                <?php
                foreach ($ref_jenis_kontainer as $key => $value) : ?>
                    <option <?= $list->KODE_JENIS_KONTAINER == $value->KODE_JENIS_KONTAINER ? 'selected' : '' ?> value="<?= $value->KODE_JENIS_KONTAINER ?>"><?= $value->KODE_JENIS_KONTAINER . ' - ' . $value->URAIAN_JENIS_KONTAINER ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Tipe</label>
            <select name="tipeKontainer" style="width: 100%;" class="form-control kontainerupdate-select2" required>
                <option value="">Pilih Jenis Kemasan</option>
                <?php
                foreach ($ref_tipe_kontainer as $key => $value) : ?>
                    <option <?= $list->KODE_TIPE_KONTAINER == $value->KODE_TIPE_KONTAINER ? 'selected' : '' ?> value="<?= $value->KODE_TIPE_KONTAINER ?>"><?= $value->KODE_TIPE_KONTAINER . ' - ' . $value->URAIAN_TIPE_KONTAINER ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<script>
    $(".kontainerupdate-select2").select2({
        dropdownParent: $("#updateModalKontainer"),
    });
</script>