<table class="table table-bordered table-striped" id="table-sec-kemasan">
    <thead>
        <tr>
            <th>SERI</th>
            <th>JUMLAH</th>
            <th>JENIS</th>
            <th>MEREK</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $value->SERI ?></td>
                <td><?= $value->JUMLAH_KEMASAN ?></td>
                <td><?= $value->KODE_KEMASAN ?></td>
                <td><?= $value->MEREK ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-sec-kemasan" data-toggle="modal" data-target="#updateModalkemasan" data-backdrop="static" data-keyboard="false" data-id="<?= $value->ID ?>">
                        <i class="dw dw-edit2"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-sec-kemasan" data-id="<?= $value->ID ?>"><i class="dw dw-delete-3"></i> </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>