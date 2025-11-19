<div class="row">
    <input type="hidden" name="id" value="<?= $list->ID ?>">
    <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
        <label>Jaminan</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Jenis Jaminan</label>
            <select name="kodeJenisJaminan" style="width: 100%;" class="form-control jaminanupdate-select2" data-placeholder="" required>
                <option value="">Pilih Jenis Jaminan</option>
                <?php
                foreach ($ref_jenis_jaminan as $key => $value) : ?>
                    <option <?= $list->KODE_JENIS_JAMINAN == $value->KODE_JENIS_JAMINAN ? 'selected' : '' ?> value="<?= $value->KODE_JENIS_JAMINAN ?>"><?= $value->KODE_JENIS_JAMINAN . ' - ' . $value->URAIAN_JENIS_JAMINAN ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Nomor Jaminan</label>
            <input style="text-transform: uppercase;" value="<?= $list->NOMOR_JAMINAN ?>" type="text" name="nomorJaminan" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Tanggal Jaminan</label>
            <input name="tanggalJaminan" type="date" value="<?= $list->TANGGAL_JAMINAN ?>" class="form-control" placeholder="Tanggal Jaminan" required>
        </div>
        <div class="form-group">
            <label>Nilai Jaminan</label>
            <input type="text" name="nilaiJaminan" value="<?= number_format($list->NILAI_JAMINAN, 2) ?>" class="form-control" onkeyup="formatangka(this)" required>
        </div>
    </div>
    <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
        <label>Jatuh Tempo & Penjamin</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Tanggal Jatuh Tempo</label>
            <input name="tanggalJatuhTempo" value="<?= $list->TANGGAL_JATUH_TEMPO ?>" type="date" class="form-control" placeholder="Tanggal Jatuh Tempo" required>
        </div>
        <div class="form-group">
            <label>Penjamin</label>
            <input style="text-transform: uppercase;" value="<?= $list->PENJAMIN ?>" type="text" name="penjamin" class="form-control" required>
        </div>
    </div>
    <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
        <label>Bukti Penerimaan Jaminan</label>
        <hr style="border: 1px solid grey;">
        <div class="form-group">
            <label>Nomor Bukti Penerimaan Jaminan</label>
            <input type="text" name="nomorBpj" value="<?= $list->NOMOR_BPJ ?>" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Tanggal Bukti Penerimaan Jaminan</label>
            <input type="date" name="tanggalBpj" value="<?= $list->TANGGAL_BPJ ?>" class="form-control" required>
        </div>
    </div>
</div>

<script>
    $(".jaminanupdate-select2").select2({
        dropdownParent: $("#updateModal"),
    });

    $(".format-harga").on("change", function(e) {
        var num = $(this).val();
        var n = Number(num).toFixed(2);
        $(this).val(n);
    });
</script>