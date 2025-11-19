<?php
$entitas = array_group_by($master['detail'], 'KODE_ENTITAS');
// die(var_dump($entitas));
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
            <!-- <div class="form-group">
                <label>Jenis NPWP</label>
                <select name="jns_npwp" id="jns_npwp" class="form-control">
                    <option value="5" selected>5 - NPWP 15 DIGIT</option>
                    <option value="6">6 - NPWP 16 DIGIT</option>
                </select>
            </div> -->
            <?php
            $identitas_db = !empty($entitas[3][0]->NOMOR_IDENTITAS) ? $entitas[3][0]->NOMOR_IDENTITAS : '';
            $nitku_asal_barang = (strlen($identitas_db) == 22 ? $identitas_db : $master['kantor']->NPWP . '000000');
            // $nitku_asal_barang = (!empty($entitas[3][0]->NOMOR_IDENTITAS) ? $entitas[3][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP) . '000000';
            ?>
            <!-- <div class="form-group" id="nitku_group">
                <label>NITKU</label>
                <input type="text" minlength="20" maxlength="22" value="<?= $nitku_value ?>" name="nitku[3]" id="nitku[3]" class="form-control">
            </div> -->
            <div class="form-group">
                <label>NPWP / NITKU</label>
                <input type="hidden" name="kodeJenisIdentitas[3]" id="npwpInput" value="6">
                <input type="text" minlength="15" maxlength="22" value="<?= $nitku_asal_barang ?>" name="nomorIdentitas[3]" class="form-control" id="nomorIdentitas[3]" autocomplete="">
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

            <!-- <div class="form-group">
                <label>Jenis NPWP</label>
                <select name="jns_npwp_tujuan" id="jns_npwp_tujuan" class="form-control">
                    <option value="5" selected>5 - NPWP 15 DIGIT</option>
                    <option value="6">6 - NPWP 16 DIGIT</option>
                </select>
            </div> -->
            <!-- <div class="form-group" id="nitku_tujuan_group">
                <label>NITKU</label>
                <input type="text" minlength="20" maxlength="22" value="" name="nitku[8]" id="nitku[8]" class="form-control autofill-kantor-nitku">
            </div> -->
            <div class="form-group">
                <label>NPWP / NITKU</label>
                <input type="hidden" name="kodeJenisIdentitas[8]" id="npwp_tujuan" value="6">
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

            <!-- <div class="form-group">
                <label>Jenis NPWP</label>
                <select name="jns_npwp_pemilik" id="jns_npwp_pemilik" class="form-control">
                    <option value="5" selected>5 - NPWP 15 DIGIT</option>
                    <option value="4">4 - LAINNYA</option>
                    <option value="6">6 - NPWP 16 DIGIT</option>
                </select>
            </div> -->
            <?php
            $identitas_db = !empty($entitas[7][0]->NOMOR_IDENTITAS) ? $entitas[7][0]->NOMOR_IDENTITAS : '';
            $nitku_pemilik = (strlen($identitas_db) == 22 ? $identitas_db : $master['kantor']->NPWP . '000000');
            
            // $nitku_pemilik = (!empty($entitas[7][0]->NOMOR_IDENTITAS) ? $entitas[7][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP) . '000000';
            ?>
            <!-- <div class="form-group" id="nitku_pemilik_group">
                <label>NITKU</label>
                <input type="text" minlength[]="15" maxlength="16" value="<?= $nitku_pemilik ?>" name="nitku[7]" id="nitku[7]" class="form-control">
            </div> -->

            <div class="form-group">
                <label>NPWP / NITKU</label>
                <input type="hidden" name="kodeJenisIdentitas[5]" id="npwp_pemilik" value="6">
                <input type="hidden" name="kodeJenisApi[7]" value="01">
                <input type="text" minlength="20" maxlength="22" name="nomorIdentitas[7]" value="<?= $nitku_pemilik ?>" class="form-control" required autocomplete="">
                <!-- <input type="text" minlength="20" maxlength="20" name="nomorIdentitas[7]" value="<?= !empty($entitas[7][0]->NOMOR_IDENTITAS) ? $entitas[7][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP ?>" class="form-control" required autocomplete=""> -->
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

<?php
    $nitku_value = (!empty($entitas[3][0]->NOMOR_IDENTITAS) ? $entitas[3][0]->NOMOR_IDENTITAS : $master['kantor']->NPWP) . '000000';
?>

<!-- <script>
    const nitkuValueFromPHP = <?= json_encode($nitku_value) ?>;

    document.getElementById("jns_npwp").addEventListener("change", function () {
        var nitkuGroup = document.getElementById("nitku_group");
        var nitkuInput = document.getElementById("nitku");

        if (this.value === "6") {
            nitkuGroup.style.display = "block";
            nitkuInput.value = nitkuValueFromPHP;
        } else {
            nitkuGroup.style.display = "none";
            nitkuInput.value = "";
        }
    });

    window.addEventListener("DOMContentLoaded", function () {
        if (document.getElementById("jns_npwp").value === "6") {
            document.getElementById("nitku_group").style.display = "block";
            document.getElementById("nitku").value = nitkuValueFromPHP;
        }
    });
</script> -->