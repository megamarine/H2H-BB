<table id="table_barang" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>NO</th>
            <th>KODE BARANG</th>
            <th>KODE HS</th>
            <th>NAMA BARANG</th>
            <th>SPESIFIKASI BARANG</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->KODE_BARANG ?></td>
                <td><?= $value->KODE_HS ?></td>
                <td><?= $value->NAMA_BARANG ?></td>
                <td><?= $value->SPESIFIKASI_BARANG ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-barang" data-toggle="modal" data-target="#modalUpdateBarang" data-id="<?= $value->ID ?>">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-barang" data-id="<?= $value->ID ?>">
                        <i class="icon-copy bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>