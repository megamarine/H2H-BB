<?php
$entitas = array_group_by($master['detail'], 'KODE_ENTITAS')
?>
<form id="add-entitas">
    <div class="row">
        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-4">
            <label>Pengusaha TPB / Pengusaha Kena Pajak</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" style="text-transform: uppercase;" name="namaEntitas[3]" value="<?= !empty($entitas[3][0]->NAMA_ENTITAS) ? $entitas[3][0]->NAMA_ENTITAS : $master['kantor']->NAMA_KANTOR ?>" class="form-control" required autocomplete="">
            </div>
            <?php
            $identitas_pengusaha_db = !empty($entitas[3][0]->NOMOR_IDENTITAS) ? $entitas[3][0]->NOMOR_IDENTITAS : '';
            $nitku_pengusaha = (strlen($identitas_pengusaha_db) == 22 ? $identitas_pengusaha_db : $master['kantor']->NPWP . '000000');
            ?>
            <div class="form-group">
                <label>NPWP / NITKU</label>
                <input type="hidden" name="kodeJenisIdentitas[3]" value="6">
                <input type="text" style="text-transform: uppercase;" minlength="15" maxlength="22" value="<?= $nitku_pengusaha ?>" name="nomorIdentitas[3]" class="form-control" required autocomplete="">
                <!-- <input type="text" style="text-transform: uppercase;" minlength="20" maxlength="20" value="<?= !empty($entitas[3][0]->NOMOR_IDENTITAS) ? $entitas[3][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP ?>" name="nomorIdentitas[3]" class="form-control" required autocomplete=""> -->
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
            <label>Penerima Barang / Pembeli Barang Kena Pajak / Penerima Jasa Kena Pajak</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Choose Vendor</label>
                <select name="idVendor[8]" class="form-control custom-select2 auto-fill-vendor" data-placeholder="">
                    <option value="">Pilih Vendor</option>
                    <?php
                    foreach ($master['vendor'] as $key => $value) : ?>
                        <option <?= !empty($entitas[8][0]->ID_VENDOR) && $entitas[8][0]->ID_VENDOR == $value->ID ? 'selected' : '' ?> value="<?= $value->ID ?>"><?= $value->NAMA_VENDOR ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" readonly style="text-transform: uppercase;" name="namaEntitas[8]" value="<?= !empty($entitas[8][0]->NAMA_ENTITAS) ? $entitas[8][0]->NAMA_ENTITAS : '' ?>" class="form-control autofill-vendor-name" required autocomplete="">
            </div>
            <div class="form-group">
                <label id="label-npw-penerima-barang">NPWP</label>
                <input type="hidden" name="kodeJenisIdentitas[8]" id="kode-jenis-identitas" value="<?= !empty($entitas[8][0]->KODE_JENIS_IDENTITAS) ? $entitas[8][0]->KODE_JENIS_IDENTITAS : '' ?>">
                <input type="hidden" name="kodeJenisApi[8]" value="02">
                <input type="text" readonly style="text-transform: uppercase;" minlength="20" maxlength="20" name="nomorIdentitas[8]" value="<?= !empty($entitas[8][0]->NOMOR_IDENTITAS) ? $entitas[8][0]->NOMOR_IDENTITAS : '' ?>" class="form-control autofill-vendor-npwp" required autocomplete="">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea style="text-transform: uppercase;" name="alamatEntitas[8]" readonly class="form-control autofill-vendor-alamat" cols="30" rows="5" required autocomplete=""><?= !empty($entitas[8][0]->ALAMAT_ENTITAS) ? $entitas[8][0]->ALAMAT_ENTITAS : '' ?></textarea>
            </div>
        </div>
        <div class="col-md-4">
            <label>Pemilik Barang</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" style="text-transform: uppercase;" name="namaEntitas[7]" value="<?= !empty($entitas[7][0]->NAMA_ENTITAS) ? $entitas[7][0]->NAMA_ENTITAS : $master['kantor']->NAMA_KANTOR ?>" class="form-control" required autocomplete="">
            </div>
            <?php
            $identitas_pemilik_db = !empty($entitas[7][0]->NOMOR_IDENTITAS) ? $entitas[7][0]->NOMOR_IDENTITAS : '';
            $nitku_pemilik = (strlen($identitas_pemilik_db) == 22 ? $identitas_pemilik_db : $master['kantor']->NPWP . '000000');
            ?>
            <div class="form-group">
                <label>NPWP / NITKU</label>
                <input type="hidden" name="kodeJenisIdentitas[7]" value="6">
                <input type="hidden" name="kodeJenisApi[7]" value="02">
                <input type="text" style="text-transform: uppercase;" minlength="15" maxlength="22" value="<?= $nitku_pemilik ?>" name="nomorIdentitas[7]" class="form-control" required autocomplete="">
                <!-- <input type="text" style="text-transform: uppercase;" minlength="20" maxlength="20" name="nomorIdentitas[7]" value="<?= !empty($entitas[7][0]->NOMOR_IDENTITAS) ? $entitas[7][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP  ?>" class="form-control" required autocomplete=""> -->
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