<table id="table_kantor" class="data-table table stripe hover nowrap">
    <thead>
        <tr>
            <th>NO</th>
            <th>KODE KANTOR</th>
            <th>URAIAN KANTOR</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->KODE_KANTOR ?></td>
                <td><?= $value->URAIAN_KANTOR ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-kantor" title="Update" data-toggle="modal" data-target="#modalUpdate" data-id="<?= $value->ID ?>"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-danger btn-sm delete-kantor" title="Delete" data-id="<?= $value->ID ?>"><i class="icon-copy bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>