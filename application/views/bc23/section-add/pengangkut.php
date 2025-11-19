<form id="add-pengangkut23">
    <div class="row">
        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
        <div class="col-md-4">
            <label>BC 1.1</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Nomor BC 1.1</label>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="nomorBC11" value="<?= !empty($master['detail']->NOMOR_BC11) ? $master['detail']->NOMOR_BC11 : '' ?>" class="form-control" required autocomplete="">
                    </div>
                    <div class="col-md-6">
                        <input type="date" name="tanggalBC11" value="<?= !empty($master['detail']->TANGGAL_BC11) ? $master['detail']->TANGGAL_BC11 : '' ?>" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Nomor Pos</label>
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="posBc11" value="<?= !empty($master['detail']->POS_BC11) ? $master['detail']->POS_BC11 : '' ?>" maxlength="4" class="form-control" required autocomplete="">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="subPosBc11[0]" value="<?= !empty($master['detail']->SUB_POS_BC11) ? substr($master['detail']->SUB_POS_BC11, 0, 4) : '' ?>" maxlength="4" class="form-control" required autocomplete="">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="subPosBc11[1]" value="<?= !empty($master['detail']->SUB_POS_BC11) ? substr($master['detail']->SUB_POS_BC11, 4, 8) : '' ?>" maxlength="4" class="form-control" required autocomplete="">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <label>Pengangkutan</label>
            <hr style="border: 1px solid grey;">
            <div class="form-group">
                <label>Cara Pengangkutan</label>
                <select name="kodeCaraAngkut" class="form-control custom-select2" required>
                    <option value="">PILIH CARA PENGANGKUTAN</option>
                    <?php
                    foreach ($master['ref_cara_angkut'] as $key => $value) : ?>
                        <option <?= !empty($master['pengangkut']) && $master['pengangkut']->KODE_CARA_ANGKUT == $value->KODE_CARA_ANGKUT ? 'selected' : '' ?> value="<?= $value->KODE_CARA_ANGKUT ?>"><?= $value->KODE_CARA_ANGKUT . ' - ' . $value->URAIAN_CARA_ANGKUT ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Sarana Pengangkut</label>
                <input type="text" style="text-transform: uppercase;" name="namaPengangkut" required value="<?= !empty($master['pengangkut']->NAMA_PENGANGKUT) ? $master['pengangkut']->NAMA_PENGANGKUT : '' ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>Nomor Voy/Flight/No.Pol</label>
                <input type="text" style="text-transform: uppercase;" name="nomorPengangkut" required value="<?= !empty($master['pengangkut']->NOMOR_PENGANGKUT) ? $master['pengangkut']->NOMOR_PENGANGKUT : '' ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>Bendera</label>
                <select name="kodeBendera" class="form-control custom-select2" required>
                    <option value="">PILIH KODE BENDERA</option>
                    <?php
                    foreach ($master['negara'] as $key => $value) : ?>
                        <option <?= !empty($master['pengangkut']) && $master['pengangkut']->KODE_BENDERA == $value->KODE_NEGARA ? 'selected' : '' ?> value="<?= $value->KODE_NEGARA ?>"><?= $value->KODE_NEGARA . ' - ' . strtoupper($value->URAIAN_NEGARA) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Tiba</label>
                <input type="date" name="tanggalTiba" required value="<?= !empty($master['detail']->TANGGAL_TIBA) ? $master['detail']->TANGGAL_TIBA : '' ?>" class="form-control">
            </div>
        </div>
        <div class="col-md-4">
            <label>Pelabuhan & Tempat Penimbunan</label>
            <hr style="border: 1px solid grey;">
            <?php
            $pelabuhan = array_group_by($master['pelabuhan'], 'KODE_PELABUHAN');
            ?>
            <div class="form-group">
                <label>Pelabuhan Muat</label>
                <select name="kodePelabuhanMuat" class="form-control select2-pelabuhan" data-placeholder='PILIH KODE PELABUHAN MUAT' required>
                    <option selected value="<?= !empty($master['detail']->KODE_PELABUHAN_MUAT) ? $master['detail']->KODE_PELABUHAN_MUAT : "" ?>">
                        <?= !empty($master['detail']->KODE_PELABUHAN_MUAT) ? $master['detail']->KODE_PELABUHAN_MUAT . ' - ' . strtoupper($pelabuhan[$master['detail']->KODE_PELABUHAN_MUAT][0]->URAIAN_PELABUHAN) : "" ?>
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label>Pelabuhan Transit</label>
                <select name="kodePelabuhanTransit" class="form-control select2-pelabuhan" data-placeholder='PILIH KODE PELABUHAN TRANSIT'>
                    <option selected value="<?= !empty($master['detail']->KODE_PELABUHAN_TRANSIT) ? $master['detail']->KODE_PELABUHAN_TRANSIT : "" ?>">
                        <?= !empty($master['detail']->KODE_PELABUHAN_TRANSIT) ? $master['detail']->KODE_PELABUHAN_TRANSIT . ' - ' . strtoupper($pelabuhan[$master['detail']->KODE_PELABUHAN_TRANSIT][0]->URAIAN_PELABUHAN) : "" ?>
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label>Pelabuhan Bongkar</label>
                <select name="kodePelabuhanBongkar" class="form-control custom-select2" data-placeholder='' required>
                    <option value="">PILIH KODE PELABUHAN BONGKAR</option>
                    <?php
                    foreach ($master['pelabuhan'] as $key => $value) : ?>
                        <?php
                        if (empty($value->KODE_KANTOR)) {
                            continue;
                        }
                        ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_PELABUHAN_BONGKAR == $value->KODE_PELABUHAN ? 'selected' : '' ?> value="<?= $value->KODE_PELABUHAN ?>"><?= $value->KODE_PELABUHAN . ' - ' . strtoupper($value->URAIAN_PELABUHAN) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tempat Penimbunan</label>
                <select name="kodeTps" class="form-control custom-select2" data-placeholder='PILIH KODE PENIMBUNAN' required>
                    <option value="">PILIH KODE PENIMBUNAN</option>
                    <?php
                    foreach ($master['tps'] as $key => $value) : ?>
                        <option <?= !empty($master['detail']) && $master['detail']->KODE_TPS == $value->KODE_TPS ? 'selected' : '' ?> value="<?= $value->KODE_TPS ?>"><?= $value->KODE_TPS . ' - ' . strtoupper($value->URAIAN_TPS) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div class="col-md-12">
            <br>
            <br>
            <button style="float: right;" type="submit" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></button>
        </div>
    </div>
</form>