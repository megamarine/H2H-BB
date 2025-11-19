<div class="row">
    <div class="col-md-6">
        <label>Kemasan</label>
        <hr style="border: 1px solid grey;">
        <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#kemasanModal" data-backdrop="static" data-keyboard="false"><i class="dw dw-add"></i> Tambah</button>
        <div id="target-sec-kemasan"></div>
    </div>
    <div class="col-md-6">
        <label>Peti Kemas</label>
        <hr style="border: 1px solid grey;">
        <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#kontainerModal" data-backdrop="static" data-keyboard="false"><i class="dw dw-add"></i> Tambah</button>
        <div id="target-sec-kontainer"></div>
    </div>
    <div class="col-md-12">
        <br>
        <br>
        <a style="float: right;" href="<?= base_url('bc261/addBc/' . $nomoraju . '?sec=transaksi') ?>" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></a>
    </div>
</div>

<div class="modal fade" id="kemasanModal" tabindex="-1" role="dialog" aria-labelledby="kemasanModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="add-kemasan" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Kemasan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Jumlah Kemasan</label>
                                <input type="text" name="jumlahKemasan" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Jenis Kemasan</label>
                                <select name="jenisKemasan" style="width: 100%;" class="form-control kemasan-select2" required>
                                    <option value="">Pilih Jenis Kemasan</option>
                                    <?php
                                    foreach ($master['ref_kemasan'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_KEMASAN ?>"><?= $value->KODE_KEMASAN . ' - ' . $value->URAIAN_KEMASAN ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Merek Kemasan</label>
                                <input type="text" name="merekKemasan" class="form-control" required>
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

<div class="modal fade" id="updateModalkemasan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="update-kemasan" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Kemasan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="target-update-sec-kemasan"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="modal fade" id="kontainerModal" tabindex="-1" role="dialog" aria-labelledby="kemasanModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="add-kontainer" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Kemasan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Nomor</label>
                                <input type="text" name="nomorKontainer" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ukuran</label>
                                <select name="ukuranKontainer" style="width: 100%;" class="form-control kontainer-select2" required>
                                    <option value="">Pilih Jenis Kemasan</option>
                                    <?php
                                    foreach ($master['ref_ukuran_kontainer'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_UKURAN_KONTAINER ?>"><?= $value->KODE_UKURAN_KONTAINER . ' - ' . $value->URAIAN_UKURAN_KONTAINER ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Jenis</label>
                                <select name="jenisKontainer" style="width: 100%;" class="form-control kontainer-select2" required data-placeholder="Pilih Jenis Kemasan">
                                    <?php
                                    foreach ($master['ref_jenis_kontainer'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_JENIS_KONTAINER ?>"><?= $value->KODE_JENIS_KONTAINER . ' - ' . $value->URAIAN_JENIS_KONTAINER ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Tipe</label>
                                <select name="tipeKontainer" style="width: 100%;" class="form-control kontainer-select2" required data-placeholder="Pilih Jenis Kemasan">
                                    <?php
                                    foreach ($master['ref_tipe_kontainer'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_TIPE_KONTAINER ?>"><?= $value->KODE_TIPE_KONTAINER . ' - ' . $value->URAIAN_TIPE_KONTAINER ?></option>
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

<div class="modal fade" id="updateModalKontainer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="update-kontainer" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Kontainer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="target-update-sec-kontainer"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>