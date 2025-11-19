<?php
$entitas = array_group_by($master['detail'], 'KODE_ENTITAS')
?>
<form id="add-entitas">
    <div class="row">
        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-4">
            <label>TPB Asal Barang / Pengusaha Kena Pajak</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="namaEntitas[3]" value="<?= !empty($entitas[3][0]->NAMA_ENTITAS) ? $entitas[3][0]->NAMA_ENTITAS : $master['kantor']->NAMA_KANTOR ?>" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>NPWP</label>
                <input type="hidden" name="kodeJenisIdentitas[3]" value="5">
                <input type="text" minlength="15" maxlength="22" value="<?= !empty($entitas[3][0]->NOMOR_IDENTITAS) ? $entitas[3][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP ?>" name="nomorIdentitas[3]" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamatEntitas[3]" class="form-control" cols="30" rows="5" required autocomplete=""><?= !empty($entitas[3][0]->ALAMAT_ENTITAS) ? $entitas[3][0]->ALAMAT_ENTITAS : $master['kantor']->ALAMAT_KANTOR ?></textarea>
            </div>
            <div class="form-group">
                <label>Nomor Izin TPB</label>
                <input type="text" name="nomorIjinEntitas[3]" value="<?= !empty($entitas[3][0]->NOMOR_IJIN_ENTITAS) ? $entitas[3][0]->NOMOR_IJIN_ENTITAS : $master['kantor']->NO_IZIN_TPB  ?>" class="form-control" autocomplete="" required>
            </div>
            <div class="form-group">
                <label>Tanggal Izin TPB</label>
                <input type="date" name="tanggalIjinEntitas[3]" value="<?= !empty($entitas[3][0]->TANGGAL_IJIN_ENTITAS) ? $entitas[3][0]->TANGGAL_IJIN_ENTITAS :  $master['kantor']->TANGGAL_IZIN_TPB  ?>" class="form-control" autocomplete="" required>
            </div>
            <div class="form-group">
                <label>NIB</label>
                <input type="text" name="nibEntitas[3]" class="form-control" value="<?= !empty($entitas[3][0]->NIB_ENTITAS) ? $entitas[3][0]->NIB_ENTITAS : $master['kantor']->NIB ?>" autocomplete="" required>
            </div>
        </div>
        <div class="col-md-4">
            <label>TPB Tujuan Barang / Pembeli Barang Kena Pajak / Penerima Jasa Kena Pajak / Penerima Barang</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Choose Kantor</label>
                <select name="idKantor[8]" class="form-control custom-select2 auto-fill-kantor" data-placeholder="Pilih Kantor">
                    <option value="">Pilih Kantor</option>
                    <?php
                    foreach ($master['ref_kantor'] as $key => $value) : ?>
                        <option <?= !empty($entitas[8][0]->ID_KANTOR) && $entitas[8][0]->ID_KANTOR == $value->ID ? 'selected' : '' ?> value="<?= $value->ID ?>"><?= $value->NAMA_KANTOR . ' - ' . $value->TEMPAT_PERNYATAAN ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="namaEntitas[8]" value="<?= !empty($entitas[8][0]->NAMA_ENTITAS) ? $entitas[8][0]->NAMA_ENTITAS : '' ?>" class="form-control autofill-kantor-nama" required autocomplete="">
            </div>
            <div class="form-group">
                <label>NPWP</label>
                <input type="hidden" name="kodeJenisIdentitas[8]" value="5">
                <input type="hidden" name="kodeJenisApi[8]" value="01">
                <input type="text" minlength="15" maxlength="22" name="nomorIdentitas[8]" value="<?= !empty($entitas[8][0]->NOMOR_IDENTITAS) ? $entitas[8][0]->NOMOR_IDENTITAS : '' ?>" class="form-control autofill-kantor-npwp" required autocomplete="">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamatEntitas[8]" class="form-control autofill-kantor-alamat" cols="30" rows="5" required autocomplete=""><?= !empty($entitas[8][0]->ALAMAT_ENTITAS) ? $entitas[8][0]->ALAMAT_ENTITAS : '' ?></textarea>
            </div>
            <div class="form-group">
                <label>Nomor Izin TPB</label>
                <input type="text" name="nomorIjinEntitas[8]" value="<?= !empty($entitas[8][0]->NOMOR_IJIN_ENTITAS) ? $entitas[8][0]->NOMOR_IJIN_ENTITAS : '' ?>" class="form-control autofill-kantor-no-izin-tpb" autocomplete="">
            </div>
            <div class="form-group">
                <label>Tanggal Izin TPB</label>
                <input type="date" name="tanggalIjinEntitas[8]" value="<?= !empty($entitas[8][0]->TANGGAL_IJIN_ENTITAS) ? $entitas[8][0]->TANGGAL_IJIN_ENTITAS : '' ?>" class="form-control autofill-kantor-tgl-izin-tpb" autocomplete="">
            </div>
        </div>
        <div class="col-md-4">
            <label>Pemilik Barang</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="namaEntitas[7]" value="<?= !empty($entitas[7][0]->NAMA_ENTITAS) ? $entitas[7][0]->NAMA_ENTITAS : $master['kantor']->NAMA_KANTOR ?>" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>NPWP</label>
                <input type="hidden" name="kodeJenisIdentitas[5]" value="5">
                <input type="hidden" name="kodeJenisApi[7]" value="01">
                <input type="text" minlength="15" maxlength="22" name="nomorIdentitas[7]" value="<?= !empty($entitas[7][0]->NOMOR_IDENTITAS) ? $entitas[7][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP ?>" class="form-control" required autocomplete="">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamatEntitas[7]" class="form-control" cols="30" rows="5" required autocomplete=""><?= !empty($entitas[7][0]->ALAMAT_ENTITAS) ? $entitas[7][0]->ALAMAT_ENTITAS : $master['kantor']->ALAMAT_KANTOR ?></textarea>
            </div>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>