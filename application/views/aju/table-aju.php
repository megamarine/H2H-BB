<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>NO</th>
            <th>KODE DOKUMEN</th>
            <th>LAST NUMBER</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->KODE_DOKUMEN ?></td>
                <td><?= $value->LAST_NUMBER ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-aju" data-toggle="modal" data-target="#modalUpdate" data-id="<?= $value->ID ?>">
                        <i class="bi bi-pencil"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>