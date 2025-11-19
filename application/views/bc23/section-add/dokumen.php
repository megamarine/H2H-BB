<div class="row">
    <div class="col-md-12">
        <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal" data-backdrop="static" data-keyboard="false"><i class="icon-copy dw dw-add"></i> Tambah</button>
        <div id="target-sec-dokumen"></div>
        <span style="color: red;">
            Note: <br>
            1. Dokumen seri ke-1 harus invoice [380]<br>
            2. Dokumen seri ke-2 harus B/L atau Master BL [704, 705]<br>
        </span>
    </div>
    <div class="col-md-12">
        <br>
        <br>
        <a style="float: right;" href="<?= base_url('bc23/addBc/' . $nomoraju . '?sec=pengangkut') ?>" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></a>
    </div>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="add-dokumen" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Dokumen Referensi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Jenis Dokumen</label>
                                <select name="jenisDokumen" style="width: 100%;" class="form-control modal-select2 triger-fasilitas" required>
                                    <option value="">Pilih Jenis Dokumen</option>
                                    <?php
                                    foreach ($master['ref_dokumen'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_DOKUMEN ?>"><?= $value->KODE_DOKUMEN . ' - ' . $value->URAIAN_DOKUMEN ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Nomor Dokumen</label>
                                <input style="text-transform: uppercase;" type="text" name="nomorDokumen" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Tanggal Dokumen</label>
                                <input type="date" name="tanggalDokumen" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12 show-fasilitas" style="display: none;">
                            <div class="form-group">
                                <label>Fasilitas Dokumen</label>
                                <select name="kodeFasilitas" style="width: 100%;" class="form-control modal-select2">
                                    <option value="">Pilih Fasilitas Dokumen</option>
                                    <?php
                                    foreach ($master['ref_fasilitas'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . $value->URAIAN_FASILITAS ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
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

<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="update-dokumen" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Dokumen Referensi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="target-update-sec-dokumen"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>