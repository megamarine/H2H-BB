<div class="form-group">
    <label>Kode Barang</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->KODE_BARANG ?>" name="kode_barang" type="text" class="form-control" placeholder="Kode Barang" required>
</div>
<div class="form-group">
    <label>Kode HS</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->KODE_HS ?>" name="kode_hs" type="text" class="form-control" placeholder="Kode HS" required>
</div>
<div class="form-group">
    <label>Nama Barang</label>
    <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->NAMA_BARANG ?>" name="nama_barang" type="text" class="form-control" placeholder="Nama Barang" required>
</div>
<div class="form-group">
    <label>Spesifikasi Barang</label>
    <textarea style="text-transform: uppercase;" name="spesifikasi_barang" class="form-control" id="" placeholder="spesifikasi barang" cols="30" rows="3" required><?= $update->SPESIFIKASI_BARANG ?></textarea>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">