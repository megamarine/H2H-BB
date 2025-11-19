<table class="table table-bordered table-striped" id="table-sec-barang">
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
    <tbody>
        <?php
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $value->SERI_BARANG ?></td>
                <td><?= $value->HS ?></td>
                <td><?= $value->URAIAN ?></td>
                <td><?= number_format($value->HARGA_PENYERAHAN,2) ?></td>
                <td><?= number_format($value->JUMLAH_SATUAN,4) ?></td>
                <td><?= $value->KODE_SATUAN ?></td>
                <td>
                    <button title="Bahan Baku" class="btn btn-primary btn-sm bahan-baku-barang25" data-toggle="modal" data-target="#bahanBakuModal" data-backdrop="static" data-keyboard="false" data-id="<?= $value->ID ?>"><i class="dw dw-list"></i></button>
                    <button class="btn btn-warning btn-sm update-sec-barang25" data-toggle="modal" data-target="#updateModal" data-backdrop="static" data-keyboard="false" data-id="<?= $value->ID ?>">
                        <i class="dw dw-edit2"></i>
                    </button>
                    <button class="btn btn-secondary btn-sm copy-sec-barang25" data-id="<?= $value->ID ?>"><i class="dw dw-copy"></i> </button>
                    <button class="btn btn-danger btn-sm delete-sec-barang25" data-id="<?= $value->ID ?>"><i class="dw dw-delete-3"></i> </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>