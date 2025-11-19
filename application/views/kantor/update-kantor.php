<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Kode Kantor</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->KODE_KANTOR ?>" name="kode_kantor" type="text" class="form-control" placeholder="Kode Kantor" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>NPWP</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->NPWP ?>" name="npwp" type="text" class="form-control" placeholder="npwp" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Nama</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->NAMA_KANTOR ?>" name="nama_kantor" type="text" class="form-control" placeholder="nama kantor" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Alamat</label>
            <textarea style="text-transform: uppercase;" name="alamat_kantor" class="form-control" id="" placeholder="alamat kantor" cols="30" rows="3" required><?= $update->ALAMAT_KANTOR ?></textarea>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Tanggal Izin TPB</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->NO_IZIN_TPB ?>" name="no_izin_tpb" type="text" class="form-control" placeholder="no izin tpb" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>NO Izin TPB</label>
            <input autocomplete="off" value="<?= $update->TANGGAL_IZIN_TPB ?>" name="tanggal_izin_tpb" type="date" class="form-control" placeholder="tanggal izin tpb" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>NIB</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->NIB ?>" name="nib" type="text" class="form-control" placeholder="nib" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Tempat Pernyataan</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->TEMPAT_PERNYATAAN ?>" name="tempat_pernyataan" type="text" class="form-control" placeholder="Tempat Pernyataan" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>PIC Pernyataan</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->PIC_PERNYATAAN ?>" name="pic_pernyataan" type="text" class="form-control" placeholder="pic Pernyataan" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Jabatan PIC</label>
            <input style="text-transform: uppercase;" autocomplete="off" value="<?= $update->JABATAN_PERNYATAAN ?>" name="jabatan_pernyataan" type="text" class="form-control" placeholder="jabatan pic" required>
        </div>
    </div>
</div>

<input type="hidden" name="id" value="<?= $update->ID ?>">