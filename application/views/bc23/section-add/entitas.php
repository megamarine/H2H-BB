<?php
$entitas = array_group_by($master['detail'], 'KODE_ENTITAS')
?>
<form id="add-entitas">
    <div class="row">
        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-4">
            <label>Importir / Pengusaha TPB</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" style="text-transform: uppercase;" name="namaEntitas[3]" value="<?= !empty($entitas[3][0]->NAMA_ENTITAS) ? $entitas[3][0]->NAMA_ENTITAS : $master['kantor']->NAMA_KANTOR ?>" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>NPWP</label>
                <input type="hidden" name="kodeJenisIdentitas[3]" value="5">
                <input type="text" style="text-transform: uppercase;" minlength="15" maxlength="16" value="<?= !empty($entitas[3][0]->NOMOR_IDENTITAS) ? $entitas[3][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP ?>" name="nomorIdentitas[3]" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea style="text-transform: uppercase;" name="alamatEntitas[3]" class="form-control" cols="30" rows="5" required autocomplete=""><?= !empty($entitas[3][0]->ALAMAT_ENTITAS) ? $entitas[3][0]->ALAMAT_ENTITAS : $master['kantor']->ALAMAT_KANTOR ?></textarea>
            </div>
            <div class="form-group">
                <label>Nomor Izin TPB</label>
                <input type="text" style="text-transform: uppercase;" name="nomorIjinEntitas[3]" value="<?= !empty($entitas[3][0]->NOMOR_IJIN_ENTITAS) ? $entitas[3][0]->NOMOR_IJIN_ENTITAS : $master['kantor']->NO_IZIN_TPB ?>" class="form-control" autocomplete="" required>
            </div>
            <div class="form-group">
                <label>Tanggal Izin TPB</label>
                <input type="date" name="tanggalIjinEntitas[3]" value="<?= !empty($entitas[3][0]->TANGGAL_IJIN_ENTITAS) ? $entitas[3][0]->TANGGAL_IJIN_ENTITAS : $master['kantor']->TANGGAL_IZIN_TPB ?>" class="form-control" autocomplete="" required>
            </div>
            <div class="form-group">
                <label>NIB</label>
                <input type="text" style="text-transform: uppercase;" name="nibEntitas[3]" class="form-control" value="<?= !empty($entitas[3][0]->NIB_ENTITAS) ? $entitas[3][0]->NIB_ENTITAS : $master['kantor']->NIB ?>" autocomplete="" required>
            </div>
        </div>
        <div class="col-md-4">
            <label>Pemasok</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Choose Vendor</label>
                <select name="idVendor[5]" class="form-control custom-select2 auto-fill-vendor" data-placeholder="">
                    <option value="">Pilih Vendor</option>
                    <?php
                    foreach ($master['vendor'] as $key => $value) : ?>
                        <option <?= !empty($entitas[5][0]->ID_VENDOR) && $entitas[5][0]->ID_VENDOR == $value->ID ? 'selected' : '' ?> value="<?= $value->ID ?>"><?= $value->NAMA_VENDOR ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" style="text-transform: uppercase;" name="namaEntitas[5]" value="<?= !empty($entitas[5][0]->NAMA_ENTITAS) ? $entitas[5][0]->NAMA_ENTITAS : '' ?>" class="form-control autofill-vendor-name" required autocomplete="">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea style="text-transform: uppercase;" name="alamatEntitas[5]" class="form-control autofill-vendor-alamat" cols="30" rows="5" required autocomplete=""><?= !empty($entitas[5][0]->ALAMAT_ENTITAS) ? $entitas[5][0]->ALAMAT_ENTITAS : '' ?></textarea>
            </div>
            <div class="form-group">
                <label>Negara</label>
                <select name="kodeNegara[5]" class="form-control custom-select2" required>
                    <option value="">Pilih Negara</option>
                    <?php
                    foreach ($master['negara'] as $key => $value) : ?>
                        <option <?= !empty($entitas[5][0]->KODE_NEGARA) && $entitas[5][0]->KODE_NEGARA == $value->KODE_NEGARA ? 'selected' : '' ?> value="<?= $value->KODE_NEGARA ?>"><?= $value->KODE_NEGARA . ' - ' . $value->URAIAN_NEGARA ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <label>Pemilik Barang</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" style="text-transform: uppercase;" name="namaEntitas[7]" value="<?= !empty($entitas[7][0]->NAMA_ENTITAS) ? $entitas[7][0]->NAMA_ENTITAS : $master['kantor']->NAMA_KANTOR ?>" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>NPWP</label>
                <input type="hidden" name="kodeJenisIdentitas[7]" value="5">
                <input type="hidden" name="kodeJenisApi[7]" value="02">
                <input type="text" style="text-transform: uppercase;" minlength="15" maxlength="16" name="nomorIdentitas[7]" value="<?= !empty($entitas[7][0]->NOMOR_IDENTITAS) ? $entitas[7][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP  ?>" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea style="text-transform: uppercase;" name="alamatEntitas[7]" class="form-control" cols="30" rows="5" required autocomplete=""><?= !empty($entitas[7][0]->ALAMAT_ENTITAS) ? $entitas[7][0]->ALAMAT_ENTITAS : $master['kantor']->ALAMAT_KANTOR ?></textarea>
            </div>
            <div class="form-group">
                <label>Nomor Izin TPB</label>
                <input type="text" style="text-transform: uppercase;" name="nomorIjinEntitas[7]" value="<?= !empty($entitas[7][0]->NOMOR_IJIN_ENTITAS) ? $entitas[7][0]->NOMOR_IJIN_ENTITAS : $master['kantor']->NO_IZIN_TPB ?>" class="form-control" autocomplete="" required>
            </div>
            <div class="form-group">
                <label>Tanggal Izin TPB</label>
                <input type="date" name="tanggalIjinEntitas[7]" value="<?= !empty($entitas[7][0]->TANGGAL_IJIN_ENTITAS) ? $entitas[7][0]->TANGGAL_IJIN_ENTITAS : $master['kantor']->TANGGAL_IZIN_TPB ?>" class="form-control" autocomplete="" required>
            </div>
            <div class="form-group">
                <label>NIB</label>
                <input type="text" style="text-transform: uppercase;" name="nibEntitas[7]" class="form-control" value="<?= !empty($entitas[7][0]->NIB_ENTITAS) ? $entitas[7][0]->NIB_ENTITAS : $master['kantor']->NIB ?>" autocomplete="" required>
            </div>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>