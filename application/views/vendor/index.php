<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal"><i class="icon-copy bi bi-plus-circle"></i> Add Vendor</button>
    <div id="target-vendor"></div>
</div>

<div class="modal fade" id="exampleModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="add-vendor">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Vendor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Vendor</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="kode_vendor" type="text" class="form-control" placeholder="Kode vendor" required>
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="nama_vendor" type="text" class="form-control" placeholder="nama vendor" required>
                    </div>
                    <div class="form-group">
                        <label>NPWP</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="npwp" type="text" class="form-control" placeholder="npwp" required>
                    </div>
                    <!-- <div class="form-group">
                        <label>Type Faktur Pajak</label>
                        <select name="type_fp" class="form-control">
                            <option value="7">BKP</option>
                            <option value="1">NON BKP</option>
                        </select>
                    </div> -->
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea style="text-transform: uppercase;" name="alamat_vendor" class="form-control" id="" placeholder="alamat vendor" cols="30" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalUpdateVendor" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalUpdateVendorLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="update-vendor">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUpdateVendorLabel">Update Vendor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="target-update-vendor"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>