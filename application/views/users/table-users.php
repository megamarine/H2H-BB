<table id="table_users" class="data-table table stripe hover nowrap">
    <thead>
        <tr>
            <th>NO</th>
            <th>USERNAME</th>
            <th>FULLNAME</th>
            <th>JABATAN</th>
            <th>KODE KANTOR</th>
            <th>API ACCESS</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->USERNAME ?></td>
                <td><?= $value->FULLNAME ?></td>
                <td><?= $value->JABATAN ?></td>
                <td><?= $value->KODE_KANTOR ?></td>
                <td>
                    <?php
                    if ($value->API_ACCESS == 1) {
                        echo 'CONNECTED';
                    } else {
                        echo 'NOT CONNECT';
                    }
                    ?>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm update-users" title="Update" data-toggle="modal" data-target="#modalUpdateUsers" data-id="<?= $value->ID ?>"><i class="bi bi-pencil"></i></button>
                    <?php
                    if ($value->API_ACCESS != 1) : ?>
                        <button class="btn btn-primary btn-sm reset-password" title="Reset Password" data-id="<?= $value->ID ?>"><i class="icon-copy bi bi-arrow-clockwise"></i></button>
                    <?php endif ?>
                    <button class="btn btn-danger btn-sm delete-users" title="Delete" data-id="<?= $value->ID ?>"><i class="icon-copy bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>