<div class="col-md-12">
    <table style="float: right;">
        <tr>
            <td>
                <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal" data-backdrop="static" data-keyboard="false"><i class="icon-copy dw dw-add"></i> Tambah</button>
            </td>
        </tr>
    </table>
    <div id="target-sec-jaminan"></div>
</div>
<div class="col-md-12">
    <br>
    <br>
    <a style="float: right;" href="<?= base_url('bc261/addBc/' . $nomoraju . '?sec=pungutan') ?>" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></a>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="add-jaminan" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Jaminan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div class="row">
                        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Jaminan</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Jenis Jaminan</label>
                                <select name="kodeJenisJaminan" style="width: 100%;" class="form-control modal-select2" data-placeholder="" required>
                                    <option value="">Pilih Jenis Jaminan</option>
                                    <?php
                                    foreach ($master['ref_jenis_jaminan'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_JENIS_JAMINAN ?>"><?= $value->KODE_JENIS_JAMINAN . ' - ' . $value->URAIAN_JENIS_JAMINAN ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Nomor Jaminan</label>
                                <input style="text-transform: uppercase;" type="text" name="nomorJaminan" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Jaminan</label>
                                <input name="tanggalJaminan" type="date" class="form-control" placeholder="Tanggal Jaminan" required>
                            </div>
                            <div class="form-group">
                                <label>Nilai Jaminan</label>
                                <input type="text" onkeyup="formatangka(this)" name="nilaiJaminan" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Jatuh Tempo & Penjamin</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Tanggal Jatuh Tempo</label>
                                <input name="tanggalJatuhTempo" type="date" class="form-control" placeholder="Tanggal Jatuh Tempo" required>
                            </div>
                            <div class="form-group">
                                <label>Penjamin</label>
                                <input style="text-transform: uppercase;" type="text" name="penjamin" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Bukti Penerimaan Jaminan</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Nomor Bukti Penerimaan Jaminan</label>
                                <input type="text" name="nomorBpj" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Bukti Penerimaan Jaminan</label>
                                <input type="date" name="tanggalBpj" class="form-control" required>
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
    <div class="modal-dialog modal-xl" role="document">
        <form id="update-jaminan" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Jaminan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div id="target-update-sec-jaminan"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>