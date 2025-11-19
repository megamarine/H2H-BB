<div class="form-group">
    <label>Kode Dokumen</label>
    <input name="kodeDokumen" type="text" autocomplete="off" value="<?= $update->KODE_DOKUMEN ?>" class="form-control" placeholder="Kode Dokumen" required>
</div>
<div class="form-group">
    <label>Kode Tujuan Pengiriman</label>
    <input name="kodeTujuanPengiriman" type="text" autocomplete="off" value="<?= $update->KODE_TUJUAN_PENGIRIMAN ?>" class="form-control" placeholder="Kode Tujuan Pengiriman" required>
</div>
<div class="form-group">
    <label>Uraian Tujuan Pengiriman</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->URAIAN_TUJUAN_PENGIRIMAN ?>" name="uraianTujuanPengiriman" type="text" class="form-control" placeholder="Uraian Tujuan Pengiriman" required>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">