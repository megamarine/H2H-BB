<div class="row">
    <div class="col-md-12" style="height: 500px;overflow-y: auto;">
        <table class="table table-bordered">
            <tr>
                <td colspan="2"><b>BC <?= $master['header']->KODE_DOKUMEN ?></b>
                </td>
            </tr>
            <tr>
                <td style="width: 20%;">Nomor Pengajuan</td>
                <td><b><?= $master['header']->NOMOR_AJU ?></b></td>
            </tr>
            <tr>
                <td style="width: 20%;">Tanggal Pengajuan</td>
                <td><b><?= date('d-m-Y', strtotime($master['header']->TANGGAL_AJU)) ?></b></td>
            </tr>
            <tr>
                <td style="vertical-align: top;">Kantor Pabean</td>
                <td>
                    <?= $master['header']->KODE_KANTOR . ' - ' . $master['header']->URAIAN_KANTOR ?>
                </td>
            </tr>
            <tr>
                <td>Tujuan Pengiriman</td>
                <td><?= $master['header']->KODE_TUJUAN_PENGIRIMAN . ' - ' . $master['header']->URAIAN_TUJUAN_PENGIRIMAN ?></td>
            </tr>
            <tr>
                <td style="width: 20%; vertical-align: top;" rowspan="4">TPB Asal Barang</td>
                <td style="height: 30px;"><?= !empty($master['entitas'][3][0]->NOMOR_IDENTITAS) ? $master['entitas'][3][0]->NOMOR_IDENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][3][0]->NAMA_ENTITAS) ? $master['entitas'][3][0]->NAMA_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][3][0]->ALAMAT_ENTITAS) ? $master['entitas'][3][0]->ALAMAT_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][3][0]->NOMOR_IJIN_ENTITAS) ? $master['entitas'][3][0]->NOMOR_IJIN_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="width: 20%; vertical-align: top;" rowspan="4">TPB Tujuan Barang</td>
                <td style="height: 30px;"><?= !empty($master['entitas'][8][0]->NOMOR_IDENTITAS) ? $master['entitas'][8][0]->NOMOR_IDENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][8][0]->NAMA_ENTITAS) ? $master['entitas'][8][0]->NAMA_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][8][0]->ALAMAT_ENTITAS) ? $master['entitas'][8][0]->ALAMAT_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][8][0]->NOMOR_IJIN_ENTITAS) ? $master['entitas'][8][0]->NOMOR_IJIN_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="width: 20%; vertical-align: top;" rowspan="3">Pemilik Barang</td>
                <td style="height: 30px;"><?= !empty($master['entitas'][7][0]->NOMOR_IDENTITAS) ? $master['entitas'][7][0]->NOMOR_IDENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][7][0]->NAMA_ENTITAS) ? $master['entitas'][7][0]->NAMA_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td style="height: 30px;"><?= !empty($master['entitas'][7][0]->ALAMAT_ENTITAS) ? $master['entitas'][7][0]->ALAMAT_ENTITAS : '' ?></td>
            </tr>
            <tr>
                <td>Dokumen Pelengkap</td>
                <td>
                    <?php
                    $x = 1;
                    foreach ($master['dokumen'] as $key => $value) {
                        echo $x++ . '. ' . $value->URAIAN_DOKUMEN . ' - ' . $value->NOMOR_DOKUMEN  . ' Tgl. ' . date('d M Y', strtotime($value->TANGGAL_DOKUMEN)) . ' <br>';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td>Pengangkut</td>
                <td>
                    Cara Pengangkutan : <?= !empty($master['pengangkut']->URAIAN_CARA_ANGKUT) ? $master['pengangkut']->URAIAN_CARA_ANGKUT : '' ?> <br>
            </tr>
            <tr>
                <td>Peti Dan Kemasan</td>
                <td>
                    <?php
                    foreach ($master['kemasan'] as $key => $value) {
                        echo  $value->JUMLAH_KEMASAN . ' - ' . $value->KODE_KEMASAN . ' <br>';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td>Kode Valuta</td>
                <td><?= $master['header']->KODE_VALUTA . ' - ' . $master['header']->URAIAN_VALUTA ?></td>
            </tr>
            <tr>
                <td>CIF</td>
                <td><?= $master['header']->CIF . ' ' . number_format($master['header']->CIF, 2) ?></td>
            </tr>
            <tr>
                <td>Harga Penyerahan</td>
                <td><?= number_format($master['header']->HARGA_PENYERAHAN, 2) ?></td>
            </tr>
            <tr>
                <td>Berat Kotor (Kg)</td>
                <td><?= $master['header']->BRUTO ?></td>
            </tr>
            <tr>
                <td>Berat Bersih (Kg)</td>
                <td><?= $master['header']->NETTO ?></td>
            </tr>
        </table>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="4">
                        Barang
                    </td>
                </tr>
                <tr>
                    <td>
                        Seri
                    </td>
                    <td>
                        - HS <br>
                        - KODE BARANG <br>
                        - Uraian
                    </td>
                    <td>
                        - Jumlah Jenis Satuan <br>
                        - Berat Bersih (Kg) <br>
                        - Volume (m3)
                    </td>
                    <td>
                        - Nilai CIF <br>
                        - Harga Penyerahan <br>
                        - Harga Perolehan <br>
                        - Nilai Penggantian/Nilai Jasa
                    </td>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($master['barang'] as $key => $value) : ?>
                    <tr>
                        <td><?= $value->SERI_BARANG ?></td>
                        <td>
                            - <?= $value->HS ?> <br>
                            - <?= $value->KODE_BARANG ?> <br>
                            - <?= $value->URAIAN ?>
                        </td>
                        <td>
                            - <?= $value->JUMLAH_SATUAN . ' - ' . $value->KODE_SATUAN ?> <br>
                            - <?= $value->NETTO ?> <br>
                            - <?= $value->VOLUME ?>
                        </td>
                        <td>
                            - <?= number_format($value->CIF, 2) ?> <br>
                            - <?= number_format($value->HARGA_PENYERAHAN, 2) ?> <br>
                            - <?= number_format($value->HARGA_PEROLEHAN, 2) ?> <br>
                            - <?= number_format($value->NILAI_JASA, 2) ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="6">
                        Bahan Baku
                    </td>
                </tr>
                <tr>
                    <td>
                        Seri
                    </td>
                    <td>
                        - Kode Kantor <br>
                        - No/Tgl Daftar
                    </td>
                    <td>
                        - HS <br>
                        - KODE BARANG <br>
                        - Uraian
                    </td>
                    <td>
                        - Jumlah<br>
                        - Satuan
                    </td>
                    <td>
                        - Nilai CIF <br>
                        - Harga Penyerahan <br>
                        - Nilai Penggantian/Nilai Jasa
                    </td>
                    <td>
                        Pungutan
                    </td>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($master['bahanbaku'] as $key => $value) : ?>
                    <tr>
                        <td><?= $value->SERI_BARANG . '.' . $value->SERI_BAHAN_BAKU ?></td>
                        <td>
                            - <?= $value->KODE_KANTOR_ASAL ?> <br>
                            - <?= $value->KODE_DOKUMEN_ASAL . ' / ' . $value->NOMOR_DAFTAR_ASAL ?><br>
                            <?= date('d-m-Y', strtotime($value->TANGGAL_DAFTAR_ASAL)) ?>
                        </td>
                        <td>
                            - <?= $value->HS ?> <br>
                            - <?= $value->KODE_BARANG ?> <br>
                            - <?= $value->URAIAN ?>
                        </td>
                        <td>
                            - <?= $value->JUMLAH_SATUAN ?> <br>
                            - <?= $value->KODE_SATUAN ?> <br>
                        </td>
                        <td>
                            - <?= number_format($value->CIF, 2) ?> <br>
                            - <?= number_format($value->HARGA_PENYERAHAN, 2) ?> <br>
                            - <?= number_format($value->NILAI_JASA, 2) ?> <br>
                        </td>
                        <td>
                            <?php
                            if (!empty($master['bahanbakutarif'][$value->ID])) {
                                foreach ($master['bahanbakutarif'][$value->ID] as $a => $pungutan) {
                                    if ($pungutan->KODE_FASILITAS == 1) {
                                        echo '(' . $pungutan->KODE_PUNGUTAN . ') ' . number_format($pungutan->NILAI_BAYAR, 2) . ', <br>';
                                    } else {
                                        echo '(' . $pungutan->KODE_PUNGUTAN . ') ' . number_format($pungutan->NILAI_FASILITAS, 2) . ', <br>';
                                    }
                                }
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="3">
                        Jaminan
                    </td>
                </tr>
                <tr>
                    <td>
                        - Jenis Jaminan <br>
                        - Nomor Jaminan <br>
                        - Tanggal Jaminan <br>
                        - Nilai Jaminan
                    </td>
                    <td>
                        - Tanggal Jatuh Tempo <br>
                        - Penjamin
                    </td>
                    <td>
                        - Nomor BPJ<br>
                        - Tanggal BPJ
                    </td>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($master['jaminan'] as $key => $value) : ?>
                    <tr>
                        <td>
                            - <?= $value->URAIAN_JENIS_JAMINAN ?> <br>
                            - <?= $value->NOMOR_JAMINAN ?><br>
                            - <?= date('d-m-Y', strtotime($value->TANGGAL_JAMINAN)) ?> <br>
                            - <?= number_format($value->NILAI_JAMINAN, 2) ?>
                        </td>
                        <td>
                            - <?= date('d-m-Y', strtotime($value->TANGGAL_JATUH_TEMPO)) ?> <br>
                            - <?= $value->PENJAMIN ?>
                        </td>
                        <td>
                            - <?= $value->NOMOR_BPJ ?><br>
                            - <?= date('d-m-Y', strtotime($value->TANGGAL_BPJ)) ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="4">Pengesahan</td>
                </tr>
                <tr>
                    <td>
                        Tempat
                    </td>
                    <td>
                        Tanggal
                    </td>
                    <td>
                        Nama
                    </td>
                    <td>
                        Jabatan
                    </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $master['header']->KOTA_TTD ?></td>
                    <td> <?= !empty($master['header']->TANGGAL_TTD) ? date('d-m-Y', strtotime($master['header']->TANGGAL_TTD)) : '' ?></td>
                    <td> <?= $master['header']->NAMA_TTD ?></td>
                    <td> <?= $master['header']->JABATAN_TTD ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php
    if (user()->API_ACCESS == 1) : ?>
        <div class="col-md-12" style="padding-top: 10px;">
            <button class="btn btn-primary btn-sm btn-block" id="kirim-dokumen">Kirim Dokumen</button>
        </div>
    <?php endif ?>
</div>