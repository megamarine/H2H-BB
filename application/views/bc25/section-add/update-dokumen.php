<div class="row">
    <input type="hidden" name="id" value="<?= $list->ID ?>">
    <div class="col-md-12">
        <div class="form-group">
            <label>Jenis Dokumen</label>
            <select name="jenisDokumen" style="width: 100%;" class="form-control modal-select2 triger-fasilitas-update" required data-placeholder="Pilih Jenis Dokumen">
                <option value=""></option>
                <?php
                foreach ($ref_dokumen as $key => $value) : ?>
                    <option <?= $list->KODE_DOKUMEN ==  $value->KODE_DOKUMEN ? 'selected' : '' ?> value="<?= $value->KODE_DOKUMEN ?>"><?= $value->KODE_DOKUMEN . ' - ' . $value->URAIAN_DOKUMEN ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Nomor Dokumen</label>
            <input type="text" style="text-transform: uppercase;" value="<?= $list->NOMOR_DOKUMEN ?>" name="nomorDokumen" placeholder="nomor dokumen" required class="form-control">
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Tanggal Dokumen</label>
            <input type="date" value="<?= $list->TANGGAL_DOKUMEN ?>" name="tanggalDokumen" required class="form-control">
        </div>
    </div>
    <div class="col-md-12 show-fasilitas-update" <?= $list->KODE_DOKUMEN != 999 ? 'style="display: none;"' : '' ?>>
        <div class="form-group">
            <label>Fasilitas Dokumen</label>
            <select name="kodeFasilitas" style="width: 100%;" class="form-control modal-select2">
                <option value="">Pilih Fasilitas Dokumen</option>
                <?php
                foreach ($ref_fasilitas as $key => $value) : ?>
                    <option <?= $list->KODE_FASILITAS == $value->KODE_FASILITAS ? 'selected' : '' ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . $value->URAIAN_FASILITAS ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<script>
    $('.modal-select2').select2({
        dropdownParent: $('#updateModal'),
    });

    $(".triger-fasilitas-update").change(function(e) {
        e.preventDefault();
        var id = $(this).val();

        if (id == 999) {
            $(".show-fasilitas-update").show();
        } else {
            $(".show-fasilitas-update").hide();
        }
    });
</script>