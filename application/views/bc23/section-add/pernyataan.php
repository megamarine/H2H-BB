<form id="add-pernyataan">
    <div class="row">
        <input type="hidden" class="form-control" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-6">
            <label>Tempat & Tanggal</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Tempat</label>
                <input type="text" name="kotaTtd" value="<?= !empty($master['detail']->KOTA_TTD) ? $master['detail']->KOTA_TTD : $master['kantor']->TEMPAT_PERNYATAAN ?>" style="text-transform: uppercase;" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggalTtd" value="<?= !empty($master['detail']->TANGGAL_TTD) ? $master['detail']->TANGGAL_TTD : date('Y-m-d') ?>" class="form-control" required>
            </div>
        </div>
        <div class="col-md-6">
            <label>Nama & Jabatan</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="namaTtd" value="<?= !empty($master['detail']->NAMA_TTD) ? $master['detail']->NAMA_TTD : $master['kantor']->PIC_PERNYATAAN ?>" style="text-transform: uppercase;" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatanTtd" value="<?= !empty($master['detail']->JABATAN_TTD) ? $master['detail']->JABATAN_TTD : $master['kantor']->JABATAN_PERNYATAAN ?>" style="text-transform: uppercase;" class="form-control" required>
            </div>
        </div>
        <div class="col-md-12" style="border: 1px solid grey;">
            <p style="text-align: justify; font-weight: bold; font-size: 16px;">Dengan ini saya menyatakan bertanggung jawab atas kebenaran hal-hal yang diberitahukan dalam dokumen ini dan keabsahan dokumen pelengkap pabean yang menjadi dasar pembuatan dokumen ini</p>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>