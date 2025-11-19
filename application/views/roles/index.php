<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal"><i class="icon-copy bi bi-plus-circle"></i> Add Roles</button>
    <div id="target-roles"></div>
</div>

<div class="modal fade" id="exampleModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="add-roles">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Roles</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Roles</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="nama_role" type="text" class="form-control" placeholder="nama role" required>
                    </div>
                    <div class="form-group">
                        <label>Roles Akses</label>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1" /> 1. Dokumen Pabean
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1.1" /> 1.1. BC 2.3
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1.2" /> 1.2. BC 2.5
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1.3" /> 1.3. BC 2.6.1
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1.4" /> 1.4. BC 2.6.2
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1.5" /> 1.5. BC 2.7
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1.6" /> 1.6. BC 4.0
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="1.7" /> 1.7. BC 4.1
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="2" /> 2. Referensi
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="2.1" /> 2.1. Kantor Pabean
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="2.2" /> 2.2. Jenis TPB
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="2.3" /> 2.3. Jenis Dokumen
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="2.4" /> 2.4. Tujuan Pengiriman
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="3" /> 3. Settings
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="3.1" /> 3.1. Nomor Aju
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="3.2" /> 3.2. Users
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="3.3" /> 3.3. Kantor
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="3.4" /> 3.4. Vendor
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="3.5" /> 3.5. Roles
                                </div>
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="3.6" /> 3.6. Barang
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="col-md-12" style="padding-top: 10px">
                                    <input type="checkbox" style="transform: scale(2); margin-right: 7px" name="access[]" value="4" /> 4. Report Excell
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalUpdateRoles" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalUpdateRolesLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="update-roles">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUpdateRolesLabel">Update Roles</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="target-update-roles"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>