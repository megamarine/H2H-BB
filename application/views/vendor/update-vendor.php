<div class="form-group">
    <label>Kode Vendor</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->KODE_VENDOR ?>" name="kode_vendor" type="text" class="form-control" placeholder="Kode vendor" required>
</div>
<div class="form-group">
    <label>NPWP</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->NPWP ?>" name="npwp" type="text" class="form-control" placeholder="npwp" required>
</div>
<!-- <div class="form-group">
    <label>Type Faktur Pajak</label>
    <select name="type_fp" class="form-control">
        <option <?= $update->TYPE_FP == 7 ? 'selected' : '' ?> value="7">BKP</option>
        <option <?= $update->TYPE_FP == 1 ? 'selected' : '' ?> value="1">NON BKP</option>
    </select>
</div> -->
<div class="form-group">
    <label>Nama</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->NAMA_VENDOR ?>" name="nama_vendor" type="text" class="form-control" placeholder="nama vendor" required>
</div>
<div class="form-group">
    <label>Alamat</label>
    <textarea style="text-transform: uppercase;" name="alamat_vendor" class="form-control" id="" placeholder="alamat vendor" cols="30" rows="3" required><?= $update->ALAMAT_VENDOR ?></textarea>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">