<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <button class="btn btn-success btn-sm" style="float: right; margin-left: 10px;" onclick="list()"><i class="dw dw-refresh"></i> Refresh</button>
    <a href="<?= base_url('bc261/saveAju') ?>" onclick="return confirm('Tambah Dokumen Baru?')" class="btn btn-primary btn-sm" style="float: right;"><i class="dw dw-add"></i> Tambah</a>
    <div id="target-list-doc"></div>
</div>

<div class="modal fade bs-example-modal-lg" data-backdrop="static" id="detailModals" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Status Dokumen
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <div class="modal-body">
                <div id="target-status"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-lg" data-backdrop="static" id="singkronasiModals" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Singkronasi Dokumen
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <div class="modal-body">
                <div id="target-singkronasi"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
            </div>
        </div>
    </div>
</div>