<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal"><i class="icon-copy bi bi-plus-circle"></i> Add Kantor</button>
    <div id="target-kantor"></div>
</div>

<div class="modal fade" id="exampleModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="add-kantor">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Kantor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Kode Kantor</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="kode_kantor" type="text" class="form-control" placeholder="Kode Kantor" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>NPWP</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="npwp" type="text" class="form-control" placeholder="npwp" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Nama</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="nama_kantor" type="text" class="form-control" placeholder="nama kantor" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea style="text-transform: uppercase;" name="alamat_kantor" class="form-control" id="" placeholder="alamat kantor" cols="30" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>NO Izin TPB</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="no_izin_tpb" type="text" class="form-control" placeholder="no izin tpb" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Tanggal Izin TPB</label>
                                <input autocomplete="off" name="tanggal_izin_tpb" type="date" class="form-control" placeholder="tanggal izin tpb" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>NIB</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="nib" type="text" class="form-control" placeholder="nib" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Tempat Pernyataan</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="tempat_pernyataan" type="text" class="form-control" placeholder="Tempat Pernyataan" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>PIC Pernyataan</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="pic_pernyataan" type="text" class="form-control" placeholder="pic Pernyataan" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Jabatan PIC</label>
                                <input style="text-transform: uppercase;" autocomplete="off" name="jabatan_pernyataan" type="text" class="form-control" placeholder="jabatan pic" required>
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

<div class="modal fade" id="modalUpdateKantor" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalUpdateKantorLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="update-kantor">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUpdateKantorLabel">Update Kantor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="target-update-kantor"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>