<div class="form-group">
    <label>Kode Jenis TPB</label>
    <input name="kodeJenistpb" type="text" autocomplete="off" value="<?= $update->KODE_JENIS_TPB ?>" class="form-control" placeholder="Kode Jenis TPB" required>
</div>
<div class="form-group">
    <label>Uraian Jenis TPB</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->URAIAN_JENIS_TPB ?>" name="uraianJenistpb" type="text" class="form-control" placeholder="Uraian Jenis TPB" required>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">