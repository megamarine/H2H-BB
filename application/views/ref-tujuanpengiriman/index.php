<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#modalAdd"><i class="icon-copy bi bi-plus-circle"></i> Add Tujuan Pengiriman</button>
    <div id="target-tujuanpengiriman">

    </div>
</div>

<div class="modal fade bs-example-modal-lg" data-backdrop="static" id="modalAdd" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Add Tujuan Pengiriman
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <form id="form-add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Dokumen</label>
                        <input name="kodeDokumen" type="text" autocomplete="off" class="form-control" placeholder="Kode Dokumen" required>
                    </div>
                    <div class="form-group">
                        <label>Kode Tujuan Pengiriman</label>
                        <input name="kodeTujuanPengiriman" type="text" autocomplete="off" class="form-control" placeholder="Kode Tujuan Pengiriman" required>
                    </div>
                    <div class="form-group">
                        <label>Uraian Tujuan Pengiriman</label>
                        <input style="text-transform: uppercase;" autocomplete="off" name="uraianTujuanPengiriman" type="text" class="form-control" placeholder="Uraian Tujuan Pengiriman" required>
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

<div class="modal fade bs-example-modal-lg" data-backdrop="static" id="modalUpdate" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Update Data
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <form id="form-update">
                <div class="modal-body">
                    <div id="target-update"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>