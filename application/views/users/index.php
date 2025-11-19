<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#modalAddUsers"><i class="icon-copy bi bi-plus-circle"></i> Add User</button>
    <div id="target-users">

    </div>
</div>

<div class="modal fade bs-example-modal-lg" data-backdrop="static" id="modalAddUsers" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Add Users
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <form id="add-users">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Api Access</label>
                        <select name="api_access" class="custom-select2 form-control" style="width: 100%;" required>
                            <option value="1">YES</option>
                            <option value="0">NO</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input name="username" type="text" autocomplete="off" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <label>Fullname</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="fullname" type="text" class="form-control" placeholder="Fullname" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="jabatan" type="text" class="form-control" placeholder="Jabatan" required>
                    </div>
                    <div class="form-group">
                        <label>Kode Kantor</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="kode_kantor" type="text" class="form-control" placeholder="Kode Kantor" required>
                    </div>
                    <div class="form-group">
                        <label>Role Akses</label>
                        <select name="id_roles" class="custom-select2 form-control" style="width: 100%;" data-placeholder='Chosee One' required>
                            <?php
                            foreach ($roles as $key => $value) : ?>
                                <option value="<?= $value->ID ?>"><?= $value->NAMA_ROLE ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <span style="color: red;">Note : Jika API ACCESS => YES, USERNAME wajib disamakan dengan username portal ciesa</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-lg" data-backdrop="static" id="modalUpdateUsers" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Large modal
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <form id="update-users">
                <div class="modal-body">
                    <div id="target-update-users"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>