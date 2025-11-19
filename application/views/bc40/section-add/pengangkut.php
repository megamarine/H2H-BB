<form id="add-pengangkut">
    <input type="hidden" name="nomoraju" value="<?= $nomoraju ?>">
    <div class="col-md-12">
        <label>Pengangkutan</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Jenis Sarana Pengangkut</label>
            <input type="text" style="text-transform: uppercase;" name="namaPengangkut" required value="<?= !empty($master['pengangkut']->NAMA_PENGANGKUT) ? $master['pengangkut']->NAMA_PENGANGKUT : '' ?>" class="form-control">
        </div>
        <div class="form-group">
            <label>Nomor Sarana Pengangkut</label>
            <input type="text" style="text-transform: uppercase;" name="nomorPengangkut" required value="<?= !empty($master['pengangkut']->NOMOR_PENGANGKUT) ? $master['pengangkut']->NOMOR_PENGANGKUT : '' ?>" class="form-control">
        </div>
    </div>
    <div class="col-md-12">
        <br>
        <br>
        <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
    </div>
</form>