<table id="table_jenistpb" class="data-table table stripe hover nowrap">
    <thead>
        <tr>
            <th>NO</th>
            <th>KODE JENIS TPB</th>
            <th>URAIAN JENIS TPB</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->KODE_JENIS_TPB ?></td>
                <td><?= $value->URAIAN_JENIS_TPB ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-jenistpb" title="Update" data-toggle="modal" data-target="#modalUpdate" data-id="<?= $value->ID ?>"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-danger btn-sm delete-jenistpb" title="Delete" data-id="<?= $value->ID ?>"><i class="icon-copy bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>