<table class="table table-bordered table-striped" id="table_bahan_import">
    <thead>
        <tr>
            <th>SERI</th>
            <th>HS</th>
            <th>URAIAN</th>
            <th>NILAI BARANG</th>
            <th>JUMLAH SATUAN</th>
            <th>KODE SATUAN</th>
            <th></th>
        </tr>
    </thead>
    <?php
    foreach ($list as $key => $value) : ?>
        <tr>
            <td><?= $value->SERI_BAHAN_BAKU ?></td>
            <td><?= $value->HS ?></td>
            <td><?= $value->URAIAN ?></td>
            <td><?= number_format($value->HARGA_PENYERAHAN,2) ?></td>
            <td><?= number_format($value->JUMLAH_SATUAN,4) ?></td>
            <td><?= $value->KODE_SATUAN ?></td>
            <td>
                <button class="btn btn-warning btn-sm update-bahan-import" data-dismiss="modal" data-toggle="modal" data-target="#updateBahanImportModal" data-backdrop="static" data-keyboard="false" data-id="<?= $value->ID ?>"><i class="dw dw-edit2"></i>
                </button>
                <button class="btn btn-danger btn-sm delete-bahan-import" data-id="<?= $value->ID ?>"><i class="dw dw-delete-3"></i></i></button>
            </td>
        </tr>
    <?php endforeach; ?>
</table>