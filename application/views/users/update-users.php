<div class="form-group">
    <label>Api Access</label>
    <select name="api_access" class="custom-select2 form-control" style="width: 100%;" data-placeholder='Chosee One' required>
        <option <?= $update->API_ACCESS == 1 ? 'selected' : '' ?> value="1">YES</option>
        <option <?= $update->API_ACCESS == 0 ? 'selected' : '' ?> value="0">NO</option>
    </select>
</div>
<div class="form-group">
    <label>Username (On Ciesa Portal)</label>
    <input name="username" type="text" class="form-control" value="<?= $update->USERNAME ?>" placeholder="Username" required>
</div>
<div class="form-group">
    <label>Fullname</label>
    <input style="text-transform: uppercase;" name="fullname" value="<?= $update->FULLNAME ?>" type="text" class="form-control" placeholder="Fullname" required>
</div>
<div class="form-group">
    <label>Jabatan</label>
    <input style="text-transform: uppercase;" name="jabatan" type="text" value="<?= $update->JABATAN ?>" class="form-control" placeholder="Jabatan" required>
</div>
<div class="form-group">
    <label>Kode Kantor</label>
    <input style="text-transform: uppercase;" name="kode_kantor" type="text" class="form-control" value="<?= $update->KODE_KANTOR ?>" placeholder="Kode Kantor" required>
</div>
<div class="form-group">
    <label>Role Akses</label>
    <select name="id_roles" class="custom-select2 form-control" style="width: 100%;" data-placeholder='Chosee One' required>
        <?php
        foreach ($roles as $key => $value) : ?>
            <option <?= $value->ID == $update->ID_ROLES ? 'selected' : ''  ?> value="<?= $value->ID ?>"><?= $value->NAMA_ROLE ?></option>
        <?php endforeach ?>
    </select>
</div>
<input type="hidden" name="id" value="<?= $update->ID ?>">

<script>
    $(".custom-select2").select2({
        allowClear: true,
        // minimumInputLength: 2,
    });
</script>