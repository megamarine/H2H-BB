<div class="row">
    <div class="col-md-12">
        <table style="float: right;">
            <tr>
                <td>
                    <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal" data-backdrop="static" data-keyboard="false"><i class="icon-copy dw dw-add"></i> Tambah</button>
                </td>
            </tr>
        </table>
        <div id="target-sec-barang"></div>
    </div>
    <div class="col-md-12">
        <br>
        <br>
        <a style="float: right;" href="<?= base_url('bc40/addBc/' . $nomoraju . '?sec=pungutan') ?>" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></a>
    </div>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="add-barang" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div class="row">
                        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Jenis</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Ref Barang</label>
                                <select name="idRefBarang" style="width: 100%;" class="form-control select2-barang auto-fill-barang" data-placeholder="">
                                </select>
                            </div>
                            <div class="form-group">
                                <label>HS</label>
                                <input style="text-transform: uppercase;" type="text" name="hs" class="form-control autofill-barang-hs" required>
                            </div>
                            <div class="form-group">
                                <label>Kode Barang</label>
                                <input style="text-transform: uppercase;" name="kodeBarang" type="text" class="form-control autofill-barang-kode" placeholder="Kode" required>
                            </div>
                            <div class="form-group">
                                <label>Uraian</label>
                                <textarea style="text-transform: uppercase;" name="uraian" id="" cols="30" rows="3" class="form-control autofill-barang-uraian" placeholder="Uraian" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Merek</label>
                                <input style="text-transform: uppercase;" type="text" name="merek" class="form-control" placeholder="Merek">
                            </div>
                            <div class="form-group">
                                <label>Tipe</label>
                                <input style="text-transform: uppercase;" type="text" name="tipe" class="form-control" placeholder="Tipe">
                            </div>
                            <div class="form-group">
                                <label>Ukuran</label>
                                <input style="text-transform: uppercase;" type="text" name="ukuran" class="form-control" placeholder="Ukuran">
                            </div>
                            <div class="form-group">
                                <label>Spesifikasi Lain</label>
                                <input style="text-transform: uppercase;" type="text" name="spesifikasiLain" class="form-control autofill-barang-spesifikasi" placeholder="Spesifikasi Lain">
                            </div>
                        </div>
                        <div class="col-md-8" style="border: 1px solid #e9ecef; border-top: none;">
                            <div class="row">
                                <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none;border-left: none;">
                                    <label>Jumlah & Kemasan</label>
                                    <hr style="border: 1px solid grey;">
                                    <div class="form-group">
                                        <label>Satuan</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input name="jumlahSatuan" type="text" class="form-control format-jumlah" placeholder="Nominal Satuan" required>
                                            </div>
                                            <div class="col-md-6">
                                                <select name="kodeSatuan" style="width: 100%;" class="form-control modal-select2" required>
                                                    <option value="">Pilih Satuan</option>
                                                    <?php
                                                    foreach ($master['ref_satuan'] as $key => $value) : ?>
                                                        <option value="<?= $value->KODE_SATUAN ?>"><?= $value->KODE_SATUAN . ' - ' . $value->URAIAN_SATUAN ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Kemasan</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input name="jumlahKemasan" type="number" class="form-control" placeholder="Jumlah Kemasan" required>
                                            </div>
                                            <div class="col-md-6">
                                                <select name="kodeKemasan" style="width: 100%;" class="form-control modal-select2" required>
                                                    <option value="">Pilih Kemasan</option>
                                                    <?php
                                                    foreach ($master['ref_kemasan'] as $key => $value) : ?>
                                                        <option value="<?= $value->KODE_KEMASAN ?>"><?= $value->KODE_KEMASAN . ' - ' . strtoupper($value->URAIAN_KEMASAN) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Volume (M3)</label>
                                        <input type="text" name="volume" class="form-control format-jumlah" placeholder="Volume" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Berat Bersih (Kg)</label>
                                        <input type="text" name="netto" class="form-control format-jumlah" placeholder="Berat Bersih" required>
                                    </div>
                                </div>
                                <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none;">
                                    <label>Harga</label>
                                    <hr style="border: 1px solid grey;">
                                    <div class="form-group">
                                        <label>Harga Penyerahan / Harga Jual</label>
                                        <input type="text" name="hargaPenyerahan" class="form-control" onkeyup="formatangka(this)" placeholder="Harga Penyerahan / Harga Jual" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Nilai Penggantian / Nilai Jasa</label>
                                        <input type="text" name="nilaiJasa" class="form-control" onkeyup="formatangka(this)" placeholder="Nilai Penggantian / Nilai Jasa">
                                    </div>
                                    <div class="form-group">
                                        <label>Diskon</label>
                                        <input type="text" name="diskon" class="form-control" onkeyup="formatangka(this)" placeholder="Diskon">
                                    </div>
                                </div>
                                <div class="col-md-12" style="border: 1px solid #e9ecef;border-left: none; padding-top: 15px;">
                                    <label>Pungutan</label>
                                    <hr style="border: 1px solid grey;">
                                    <div class="form-group">
                                        <label>PPN (%)</label>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <input type="hidden" value="PPN" name="kodePungutan">
                                                <input type="hidden" value="1" name="kodeTarif">
                                                <input type="number" name="tarif" class="form-control format-harga" value="11" required>
                                            </div>
                                            <div class="col-md-4">
                                                <select name="kodeFasilitas" style="width: 100%;" class="form-control modal-select2" required>
                                                    <option value="">Pilih Fasilitas</option>
                                                    <?php
                                                    foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                        <option value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="number" name="tarifFasilitas" class="form-control format-harga" value="100" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
        <form id="update-barang" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div id="target-update-sec-barang"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form id="import-barang" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Import Excell Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="file" name="userfile" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>