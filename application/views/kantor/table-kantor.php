<table id="table_kantor" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>NO</th>
            <th>KODE KANTOR</th>
            <th>NPWP</th>
            <th>NAMA KANTOR</th>
            <th>ALAMAT KANTOR</th>
            <th>NO IZIN TPB</th>
            <th>TANGGAL IZIN TPB</th>
            <th>NIB</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td style="vertical-align: top;"><?= $no++; ?></td>
                <td style="vertical-align: top;"><?= $value->KODE_KANTOR ?></td>
                <td style="vertical-align: top;"><?= $value->NPWP ?></td>
                <td style="vertical-align: top;"><?= $value->NAMA_KANTOR ?></td>
                <td style="vertical-align: top;"><?= $value->ALAMAT_KANTOR ?></td>
                <td style="vertical-align: top;"><?= $value->NO_IZIN_TPB ?></td>
                <td style="vertical-align: top;"><?= $value->TANGGAL_IZIN_TPB ?></td>
                <td style="vertical-align: top;"><?= $value->NIB ?></td>
                <td style="vertical-align: top;">
                    <button class="btn btn-warning btn-sm update-kantor" data-toggle="modal" data-target="#modalUpdateKantor" data-id="<?= $value->ID ?>">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-kantor" data-id="<?= $value->ID ?>">
                        <i class="icon-copy bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>