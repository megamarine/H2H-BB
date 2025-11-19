<table id="table_roles" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>NO</th>
            <th>NAMA ROLE</th>
            <th>ACCESS</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->NAMA_ROLE ?></td>
                <td><?= $value->ROLE_AKSES ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-roles" data-toggle="modal" data-target="#modalUpdateRoles" data-id="<?= $value->ID ?>">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-roles" data-id="<?= $value->ID ?>">
                        <i class="icon-copy bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>