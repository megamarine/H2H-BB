<div class="form-group">
    <label>Kode Dokumen</label>
    <input name="kodeDokumen" type="text" autocomplete="off" value="<?= $update->KODE_DOKUMEN ?>" class="form-control" placeholder="Kode Dokumen" required>
</div>
<div class="form-group">
    <label>Uraian Dokumen</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->URAIAN_DOKUMEN ?>" name="uraianDokumen" type="text" class="form-control" placeholder="Uraian Dokumen" required>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">