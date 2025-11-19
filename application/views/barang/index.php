<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal"><i class="icon-copy bi bi-plus-circle"></i> Add Barang</button>
    <div id="target-barang"></div>
</div>

<div class="modal fade" id="exampleModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="add-barang">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Vendor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="kode_barang" type="text" class="form-control" placeholder="Kode Barang" required>
                    </div>
                    <div class="form-group">
                        <label>Kode HS</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="kode_hs" type="text" class="form-control" placeholder="Kode HS" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="nama_barang" type="text" class="form-control" placeholder="Nama Barang" required>
                    </div>
                    <div class="form-group">
                        <label>Spesifikasi</label>
                        <textarea style="text-transform: uppercase;" name="spesifikasi_barang" class="form-control" id="" placeholder="Spesifikasi Barang" cols="30" rows="3" required></textarea>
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

<div class="modal fade" id="modalUpdateBarang" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalUpdateBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="update-barang">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUpdateBarangLabel">Update Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="target-update-barang"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>