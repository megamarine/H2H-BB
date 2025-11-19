<table id="table_jenisdokumen" class="data-table table stripe hover nowrap">
    <thead>
        <tr>
            <th>NO</th>
            <th>KODE DOKUMEN</th>
            <th>URAIAN DOKUMEN</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->KODE_DOKUMEN ?></td>
                <td><?= $value->URAIAN_DOKUMEN ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-jenisdokumen" title="Update" data-toggle="modal" data-target="#modalUpdate" data-id="<?= $value->ID ?>"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-danger btn-sm delete-jenisdokumen" title="Delete" data-id="<?= $value->ID ?>"><i class="icon-copy bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>