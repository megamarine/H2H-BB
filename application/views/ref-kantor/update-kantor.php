<div class="form-group">
    <label>Kode Kantor</label>
    <input name="kodeKantor" type="text" autocomplete="off" value="<?= $update->KODE_KANTOR ?>" class="form-control" placeholder="Kode Kantor" required>
</div>
<div class="form-group">
    <label>Uraian Kantor</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->URAIAN_KANTOR ?>" name="uraianKantor" type="text" class="form-control" placeholder="Uraian Kantor" required>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">