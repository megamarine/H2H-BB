<div class="col-md-12">
    <table style="float: right;">
        <tr>
            <td>
                <button class="btn btn-primary btn-sm" style="float: right;" data-toggle="modal" data-target="#exampleModal" data-backdrop="static" data-keyboard="false"><i class="icon-copy dw dw-add"></i> Tambah</button>
            </td>
        </tr>
    </table>

    <div id="target-sec-barang25"></div>
</div>
<div class="col-md-12">
    <br>
    <br>
    <a style="float: right;" href="<?= base_url('bc25/addBc/' . $nomoraju . '?sec=pungutan') ?>" class="btn btn-success btn-sm">Selanjutnya <i class="icon-copy dw dw-next"></i></a>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="add-barang25" method="post">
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
                                    <label>Keterangan Lain</label>
                                    <hr style="border: 1px solid grey;">
                                    <div class="form-group">
                                        <label>Penggunaan</label>
                                        <select name="kodeGunaBarang" style="width: 100%;" class="form-control modal-select2" data-placeholder="" required>
                                            <option value="">Pilih Penggunaan</option>
                                            <?php
                                            foreach ($master['ref_kode_guna'] as $key => $value) : ?>
                                                <option value="<?= $value->KODE_GUNA ?>"><?= $value->KODE_GUNA . ' - ' . strtoupper($value->URAIAN_GUNA) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Kategori Barang</label>
                                        <select name="kodeKategoriBarang" style="width: 100%;" class="form-control modal-select2" data-placeholder="" required>
                                            <option value="">Pilih Kategori Barang</option>
                                            <?php
                                            foreach ($master['ref_kategori_barangbc25'] as $key => $value) : ?>
                                                <option value="<?= $value->KODE_KATEGORI ?>"><?= $value->KODE_KATEGORI . ' - ' . strtoupper($value->URAIAN_KATEGORI) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Kondisi Barang</label>
                                        <select name="kodeKondisiBarang" style="width: 100%;" class="form-control modal-select2" data-placeholder="" required>
                                            <option value="">Pilih Kondisi</option>
                                            <option value="1">1 - TIDAK RUSAK</option>
                                            <option value="2">2 - RUSAK</option>
                                        </select>
                                    </div>
                                    <div class="form-check">
                                        <label>Jangka Waktu</label><br>
                                        <label class="form-check-label">
                                            <input class="form-check-input" type="checkbox" name="flag4Tahun" value="1">
                                            <span class="form-check-sign">> 4 Tahun</span>
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <label>Cara Perhitungan</label>
                                        <select name="kodePerhitungan" style="width: 100%;" class="form-control modal-select2" data-placeholder="" required>
                                            <option value="">Pilih Perhitungan</option>
                                            <option value="0">0 - HARGA PEMASUKAN</option>
                                            <option value="1">1 - HARGA PENYERAHAN</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none;border-left: none;">
                                    <label>Jumlah & Berat</label>
                                    <hr style="border: 1px solid grey;">
                                    <div class="form-group">
                                        <label>Satuan</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input name="jumlahSatuan" type="text" class="form-control format-jumlah" placeholder="Nominal Satuan" required>
                                            </div>
                                            <div class="col-md-6">
                                                <select name="kodeSatuan" style="width: 100%;" class="form-control modal-select2" data-placeholder="" required>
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
                                        <label>Kemasaan</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input name="jumlahKemasan" type="text" class="form-control format-jumlah" placeholder="Nominal Kemasan" required>
                                            </div>
                                            <div class="col-md-6">
                                                <select name="kodeKemasan" style="width: 100%;" class="form-control modal-select2" data-placeholder="" required>
                                                    <option value="">Pilih Kemasan</option>
                                                    <?php
                                                    foreach ($master['ref_kemasan'] as $key => $value) : ?>
                                                        <option value="<?= $value->KODE_KEMASAN ?>"><?= $value->KODE_KEMASAN . ' - ' . $value->URAIAN_KEMASAN ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Berat Bersih (Kg)</label>
                                        <input type="text" name="netto" class="form-control format-jumlah" placeholder="Berat Bersih" required>
                                    </div>
                                </div>
                                <div class="col-md-6" style="border: 1px solid #e9ecef; border-top: none; padding-top: 10px;">
                                    <label>Harga</label>
                                    <hr style="border: 1px solid grey;">
                                    <div class="form-group">
                                        <label>Nilai CIF</label>
                                        <input type="text" name="cif" class="form-control" onkeyup="formatangka(this)" value="0" placeholder="Nilai CIF" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Nilai Pabean</label>
                                        <input type="text" name="" class="form-control" onkeyup="formatangka(this)" value="0" placeholder="Nilai Pabean" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Harga Penyerahan / Harga Jual</label>
                                        <input type="text" name="hargaPenyerahan" class="form-control" onkeyup="formatangka(this)" value="0" placeholder="Harga Penyerahan / Harga Jual" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6" style="border: 1px solid #e9ecef;">
                            <label>BM</label>
                            <hr style="border: 1px solid grey;">
                            <table style="width: 100%;">
                                <tr>
                                    <td style="width: 20%;">
                                        <select name="kodePungutan[bm]" style="width: 100%;" class="form-control modal-select2" data-placeholder=" ">
                                            <option value=""></option>
                                            <option selected value="BM">BM</option>
                                            <option value="BMKITE">BMKITE</option>
                                        </select>
                                    </td>
                                    <td style="width: 20%;">
                                        <select name="kodeTarif[bm]" style="width: 100%;" class="form-control modal-select2" data-placeholder=" ">
                                            <option value=""></option>
                                            <option selected value="1">ADVALORUM</option>
                                            <option value="2">SPESIFIK</option>
                                        </select>
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="text" name="tarif[bm]" class="form-control format-harga" value="11">
                                    </td>
                                    <td style="width: 20%;">
                                        <select name="kodeFasilitas[bm]" style="width: 100%;" class="form-control modal-select2" data-placeholder=" ">
                                            <option value=""></option>
                                            <?php
                                            foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                <option <?= $value->KODE_FASILITAS == 1 ? 'selected' : ''  ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="number" name="tarifFasilitas[bm]" class="form-control format-harga" value="100">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5">
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="checkbox" value="">
                                                <span class="form-check-sign">BMT</span>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5">
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="checkbox" value="">
                                                <span class="form-check-sign">Cukai</span>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6" style="border: 1px solid #e9ecef;">
                            <div class="form-group">
                                <label>PDRI</label>
                                <hr style="border: 1px solid grey;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 40%;">
                                            PPN
                                            <input type="hidden" value="PPN" name="kodePungutan[ppn]">
                                            <input type="hidden" value="1" name="kodeTarif[ppn]">
                                        </td>
                                        <td>
                                            <input type="text" name="tarif[ppn]" class="form-control format-harga" value="11">
                                        </td>
                                        <td style="width: 20%;">
                                            <select name="kodeFasilitas[ppn]" style="width: 100%;" class="form-control modal-select2" data-placeholder=" ">
                                                <option value=""></option>
                                                <?php
                                                foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                    <option <?= $value->KODE_FASILITAS == 1 ? 'selected' : ''  ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="tarifFasilitas[ppn]" class="form-control format-harga" value="100">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            PPNBM
                                            <input type="hidden" value="PPNBM" name="kodePungutan[ppnbm]">
                                            <input type="hidden" value="1" name="kodeTarif[ppnbm]">
                                        </td>
                                        <td>
                                            <input type="text" name="tarif[ppnbm]" class="form-control format-harga" value="">
                                        </td>
                                        <td>
                                            <select name="kodeFasilitas[ppnbm]" style="width: 100%;" class="form-control modal-select2" data-placeholder=" ">
                                                <option value=""></option>
                                                <?php
                                                foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                    <option value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="tarifFasilitas[ppnbm]" class="form-control format-harga" value="100">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            PPH
                                            <input type="hidden" value="PPH" name="kodePungutan[pph]">
                                            <input type="hidden" value="1" name="kodeTarif[pph]">
                                        </td>
                                        <td>
                                            <input type="text" name="tarif[pph]" class="form-control format-harga" value="2.5">
                                        </td>
                                        <td>
                                            <select name="kodeFasilitas[pph]" style="width: 100%;" class="form-control modal-select2" data-placeholder=" ">
                                                <option value=""></option>
                                                <?php
                                                foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                    <option <?= $value->KODE_FASILITAS == 1 ? 'selected' : ''  ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="tarifFasilitas[pph]" class="form-control format-harga" value="100">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="update-barang25" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div id="target-update-sec-barang25"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="bahanBakuModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">List Bahan Baku Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12" style="border-right: 1px solid grey;">
                        <button class="btn btn-success btn-sm" style="float: right;" data-dismiss="modal" data-toggle="modal" data-target="#tambahBahanImportModal" data-backdrop="static" data-keyboard="false"><i class="icon-copy dw dw-add"></i> Tambah Bahan Import</button><br><br>
                        <div id="target-bahan-import"></div>
                    </div>
                    <div class="col-md-12" style="padding-top: 10px; border-top: 2px solid;">
                        <button class="btn btn-success btn-sm" style="float: right;" data-dismiss="modal" data-toggle="modal" data-target="#tambahBahanLokalModal" data-backdrop="static" data-keyboard="false"><i class="icon-copy dw dw-add"></i> Tambah Bahan Lokal</button><br><br>
                        <div id="target-bahan-lokal"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahBahanImportModal" tabindex="-2" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="add-bahanbakubarang-import" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Bahan Baku Barang Import</h5>
                    <button type="button" class="close" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div class="row">
                        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
                        <input type="hidden" name="idBarang" class="idbarang">
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Dokumen Asal</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Kode kantor</label>
                                <select name="kodeKantorAsal" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder="">
                                    <option value="">Pilih Kode Kantor</option>
                                    <?php
                                    foreach ($master['kantor'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_KANTOR ?>"><?= $value->KODE_KANTOR . ' - ' . $value->URAIAN_KANTOR ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Kode Dokumen Asal</label>
                                <select name="kodeDokumenAsal" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder="">
                                    <option value="">Pilih Kode Dokumen Asal</option>
                                    <option value="23">23</option>
                                    <option value="27">27</option>
                                    <option value="40">40</option>
                                    <option value="999">999</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Nomor Daftar Asal</label>
                                <input name="nomorDaftarAsal" type="text" class="form-control" placeholder="Nomor Daftar Asal">
                            </div>
                            <div class="form-group">
                                <label>Tanggal Daftar Asal</label>
                                <input name="tanggalDaftarAsal" type="date" class="form-control" placeholder="Tanggal Daftar Asal">
                            </div>
                            <div class="form-group">
                                <label>Nomor AJU Asal</label>
                                <input name="nomorAjuAsal" type="text" class="form-control" placeholder="Nomor Aju Asal">
                            </div>
                            <div class="form-group">
                                <label>Seri Barang Asal</label>
                                <input name="seriBarangAsal" type="text" class="form-control" placeholder="Seri Barang Asal">
                            </div>
                        </div>
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Jenis</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Ref Barang</label>
                                <select name="idRefBarang" style="width: 100%;" class="form-control select2-bahanimport auto-fill-bahan-import" data-placeholder="">
                                </select>
                            </div>
                            <div class="form-group">
                                <label>HS</label>
                                <input style="text-transform: uppercase;" type="text" name="hs" class="form-control autofill-bahan-import-hs">
                            </div>
                            <div class="form-group">
                                <label>Kode Barang</label>
                                <input style="text-transform: uppercase;" name="kodeBarang" type="text" class="form-control autofill-bahan-import-kode" placeholder="Kode">
                            </div>
                            <div class="form-group">
                                <label>Uraian</label>
                                <textarea style="text-transform: uppercase;" name="uraian" id="" cols="30" rows="3" class="form-control autofill-bahan-import-uraian" placeholder="Uraian"></textarea>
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
                                <input style="text-transform: uppercase;" type="text" name="spesifikasiLain" class="form-control autofill-bahan-import-spesifikasi" placeholder="Spesifikasi Lain">
                            </div>
                        </div>
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Jumlah & Berat</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Satuan</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input name="jumlahSatuan" type="text" class="form-control format-jumlah" placeholder="Nominal Satuan">
                                    </div>
                                    <div class="col-md-6">
                                        <select name="kodeSatuan" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder="">
                                            <option value="">Pilih Satuan</option>
                                            <?php
                                            foreach ($master['ref_satuan'] as $key => $value) : ?>
                                                <option value="<?= $value->KODE_SATUAN ?>"><?= $value->KODE_SATUAN . ' - ' . $value->URAIAN_SATUAN ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <br>
                            <label>Harga</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Nilai CIF</label>
                                <input type="text" name="cif" class="form-control" onkeyup="formatangka(this)" value="0" placeholder="Nilai CIF" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6" style="border: 1px solid #e9ecef;">
                            <label>BM</label>
                            <hr style="border: 1px solid grey;">
                            <table style="width: 100%;">
                                <tr>
                                    <td style="width: 20%;">
                                        <select name="kodePungutan[bm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                                            <option value=""></option>
                                            <option selected value="BM">BM</option>
                                            <option value="BMKITE">BMKITE</option>
                                        </select>
                                    </td>
                                    <td style="width: 20%;">
                                        <select name="kodeTarif[bm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                                            <option value=""></option>
                                            <option selected value="1">ADVALORUM</option>
                                            <option value="2">SPESIFIK</option>
                                        </select>
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="text" name="tarif[bm]" class="form-control format-harga" value="11">
                                    </td>
                                    <td style="width: 20%;">
                                        <select name="kodeFasilitas[bm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                                            <option value=""></option>
                                            <?php
                                            foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                <option <?= $value->KODE_FASILITAS == 1 ? 'selected' : ''  ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td style="width: 20%;">
                                        <input type="number" name="tarifFasilitas[bm]" class="form-control format-harga" value="100">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5">
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="checkbox" value="">
                                                <span class="form-check-sign">BMT</span>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5">
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="checkbox" value="">
                                                <span class="form-check-sign">Cukai</span>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6" style="border: 1px solid #e9ecef;">
                            <div class="form-group">
                                <label>PDRI</label>
                                <hr style="border: 1px solid grey;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 40%;">
                                            PPN
                                            <input type="hidden" value="PPN" name="kodePungutan[ppn]">
                                            <input type="hidden" value="1" name="kodeTarif[ppn]">
                                        </td>
                                        <td>
                                            <input type="text" name="tarif[ppn]" class="form-control format-harga" value="11">
                                        </td>
                                        <td style="width: 20%;">
                                            <select name="kodeFasilitas[ppn]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                                                <option value=""></option>
                                                <?php
                                                foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                    <option <?= $value->KODE_FASILITAS == 1 ? 'selected' : ''  ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="tarifFasilitas[ppn]" class="form-control format-harga" value="100">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            PPNBM
                                            <input type="hidden" value="PPNBM" name="kodePungutan[ppnbm]">
                                            <input type="hidden" value="1" name="kodeTarif[ppnbm]">
                                        </td>
                                        <td>
                                            <input type="text" name="tarif[ppnbm]" class="form-control format-harga" value="11">
                                        </td>
                                        <td>
                                            <select name="kodeFasilitas[ppnbm]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                                                <option value=""></option>
                                                <?php
                                                foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                    <option value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="tarifFasilitas[ppnbm]" class="form-control format-harga" value="100">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            PPH
                                            <input type="hidden" value="PPH" name="kodePungutan[pph]">
                                            <input type="hidden" value="1" name="kodeTarif[pph]">
                                        </td>
                                        <td>
                                            <input type="text" name="tarif[pph]" class="form-control format-harga" value="11">
                                        </td>
                                        <td>
                                            <select name="kodeFasilitas[pph]" style="width: 100%;" class="form-control bahanimport-select2" data-placeholder=" ">
                                                <option value=""></option>
                                                <?php
                                                foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                    <option <?= $value->KODE_FASILITAS == 1 ? 'selected' : ''  ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="tarifFasilitas[pph]" class="form-control format-harga" value="100">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="tambahBahanLokalModal" tabindex="-2" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="add-bahanbakubarang-lokal" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Bahan Baku Barang Lokal</h5>
                    <button type="button" class="close" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div class="row">
                        <input type="hidden" name="nomorAju" value="<?= $nomoraju ?>">
                        <input type="hidden" name="idBarang" class="idbarang">
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Dokumen Asal</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Kode kantor</label>
                                <select name="kodeKantorAsal" style="width: 100%;" class="form-control bahanlokal-select2" required data-placeholder="">
                                    <option value="">Pilih Kode Kantor</option>
                                    <?php
                                    foreach ($master['kantor'] as $key => $value) : ?>
                                        <option value="<?= $value->KODE_KANTOR ?>"><?= $value->KODE_KANTOR . ' - ' . $value->URAIAN_KANTOR ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Kode Dokumen Asal</label>
                                <select name="kodeDokumenAsal" style="width: 100%;" class="form-control bahanlokal-select2" required data-placeholder="">
                                    <option value="">Pilih Kode Dokumen Asal</option>
                                    <option value="23">23</option>
                                    <option value="27">27</option>
                                    <option value="40">40</option>
                                    <option value="999">999</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Nomor Daftar Asal</label>
                                <input name="nomorDaftarAsal" type="text" class="form-control" placeholder="Nomor Daftar Asal" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Daftar Asal</label>
                                <input name="tanggalDaftarAsal" type="date" class="form-control" placeholder="Tanggal Daftar Asal" required>
                            </div>
                            <div class="form-group">
                                <label>Nomor AJU Asal</label>
                                <input name="nomorAjuAsal" type="text" class="form-control" placeholder="Nomor Aju Asal" required>
                            </div>
                            <div class="form-group">
                                <label>Seri Barang Asal</label>
                                <input name="seriBarangAsal" type="text" class="form-control" placeholder="Seri Barang Asal" required>
                            </div>
                        </div>
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Jenis</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Ref Barang</label>
                                <select name="idRefBarang" style="width: 100%;" class="form-control select2-bahanlokal auto-fill-bahan-lokal" data-placeholder="">
                                </select>
                            </div>
                            <div class="form-group">
                                <label>HS</label>
                                <input style="text-transform: uppercase;" type="text" name="hs" class="form-control autofill-bahan-lokal-hs">
                            </div>
                            <div class="form-group">
                                <label>Kode Barang</label>
                                <input style="text-transform: uppercase;" name="kodeBarang" type="text" class="form-control autofill-bahan-lokal-kode" placeholder="Kode">
                            </div>
                            <div class="form-group">
                                <label>Uraian</label>
                                <textarea style="text-transform: uppercase;" name="uraian" id="" cols="30" rows="3" class="form-control autofill-bahan-lokal-uraian" placeholder="Uraian"></textarea>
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
                                <input style="text-transform: uppercase;" type="text" name="spesifikasiLain" class="form-control autofill-bahan-lokal-spesifikasi" placeholder="Spesifikasi Lain">
                            </div>
                        </div>
                        <div class="col-md-4" style="border: 1px solid #e9ecef; border-top: none;">
                            <label>Jumlah & Berat</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Satuan</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input name="jumlahSatuan" type="text" class="form-control format-jumlah" placeholder="Nominal Satuan" required>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="kodeSatuan" style="width: 100%;" class="form-control bahanlokal-select2" data-placeholder="" required>
                                            <option value="">Pilih Satuan</option>
                                            <?php
                                            foreach ($master['ref_satuan'] as $key => $value) : ?>
                                                <option value="<?= $value->KODE_SATUAN ?>"><?= $value->KODE_SATUAN . ' - ' . $value->URAIAN_SATUAN ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <br>
                            <label>Harga</label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>Harga Penyerahan / Harga Jual</label>
                                <input type="text" name="hargaPenyerahan" class="form-control" onkeyup="formatangka(this)" value="0" placeholder="Harga Penyerahan / Harga Jual" required>
                            </div>
                            <div class="form-group">
                                <label>Harga Perolehan</label>
                                <input type="text" name="hargaPerolehan" class="form-control" onkeyup="formatangka(this)" value="0" placeholder="Harga Perolehan" required>
                            </div>
                            <br>
                            <br>
                            <label></label>
                            <hr style="border: 1px solid grey;">
                            <div class="form-group">
                                <label>PPN (%)</label>
                                <div class="row">
                                    <div class="col-md-3">
                                        <input type="hidden" value="PPNLOKAL" name="kodePungutan">
                                        <input type="hidden" value="1" name="kodeTarif">
                                        <input type="number" name="tarif" class="form-control format-harga" value="11">
                                    </div>
                                    <div class="col-md-6">
                                        <select name="kodeFasilitas" style="width: 100%;" class="form-control bahanlokal-select2" data-placeholder="Pilih Fasilitas">
                                            <option value=""></option>
                                            <?php
                                            foreach ($master['ref_tarif_fasilitas'] as $key => $value) : ?>
                                                <option <?= $value->KODE_FASILITAS == 1 ? 'selected' : ''  ?> value="<?= $value->KODE_FASILITAS ?>"><?= $value->KODE_FASILITAS . ' - ' . strtoupper($value->URAIAN_FASILITAS) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="tarifFasilitas" class="form-control format-harga" value="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="updateBahanLokalModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="update-bahanbakubarang-lokal" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Bahan Baku Lokal</h5>
                    <button type="button" class="close" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div id="target-update-bahan-lokal"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="updateBahanImportModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form id="update-bahanbakubarang-import" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Bahan Baku Import</h5>
                    <button type="button" class="close" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; height: 600px;">
                    <div id="target-update-bahan-import"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-toggle="modal" data-target="#bahanBakuModal"><i class="icon-copy fa fa-close" aria-hidden="true"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="icon-copy fa fa-save" aria-hidden="true"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form id="import-barang25" method="post">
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
                    <button type="button" class="btn btn-secondary btn-xs" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-xs">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>