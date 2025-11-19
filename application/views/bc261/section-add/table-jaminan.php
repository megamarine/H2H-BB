<table class="table table-bordered table-striped" id="table-sec-jaminan">
    <thead>
        <tr>
            <th>JENIS</th>
            <th>NOMOR</th>
            <th>TANGGAL</th>
            <th>NILAI</th>
            <th>JATUH TEMPO</th>
            <th>PEMJAMIN</th>
            <th>NOMOR BPJ</th>
            <th>TANGGAL BPJ</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $value->URAIAN_JENIS_JAMINAN ?></td>
                <td><?= $value->NOMOR_JAMINAN ?></td>
                <td><?= $value->TANGGAL_JAMINAN ?></td>
                <td><?= number_format($value->NILAI_JAMINAN, 2) ?></td>
                <td><?= $value->TANGGAL_JATUH_TEMPO ?></td>
                <td><?= $value->PENJAMIN ?></td>
                <td><?= $value->NOMOR_BPJ ?></td>
                <td><?= $value->TANGGAL_BPJ ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-sec-jaminan" data-toggle="modal" data-target="#updateModal" data-backdrop="static" data-keyboard="false" data-id="<?= $value->ID ?>">
                        <i class="dw dw-edit2"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-sec-jaminan" data-id="<?= $value->ID ?>"><i class="dw dw-delete-3"></i> </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>