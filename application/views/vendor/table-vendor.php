<table id="table_vendor" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>NO</th>
            <th>KODE VENDOR</th>
            <th>NAMA VENDOR</th>
            <th>NPWP</th>
            <!-- <th>TYPE FP</th> -->
            <th>ALAMAT VENDOR</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->KODE_VENDOR ?></td>
                <td><?= $value->NAMA_VENDOR ?></td>
                <td><?= $value->NPWP ?></td>
                <!-- <td><?= $value->TYPE_FP ?></td> -->
                <td><?= $value->ALAMAT_VENDOR ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-vendor" data-toggle="modal" data-target="#modalUpdateVendor" data-id="<?= $value->ID ?>">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-vendor" data-id="<?= $value->ID ?>">
                        <i class="icon-copy bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>