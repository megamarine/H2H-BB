<table class="table table-bordered table-striped" id="table-sec-kontainer">
    <thead>
        <tr>
            <th>SERI</th>
            <th>NOMOR</th>
            <th>UKURAN</th>
            <th>JENIS</th>
            <th>TIPE</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($list as $key => $value) : ?>
            <tr>
                <td style="vertical-align: top;"><?= $value->SERI ?></td>
                <td style="vertical-align: top;"><?= $value->NOMOR_KONTAINER ?></td>
                <td style="vertical-align: top;"><?= $value->URAIAN_UKURAN_KONTAINER ?></td>
                <td style="vertical-align: top;"><?= $value->URAIAN_JENIS_KONTAINER ?></td>
                <td style="vertical-align: top;"><?= $value->URAIAN_TIPE_KONTAINER ?></td>
                <td>
                    <button class="btn btn-warning btn-sm update-sec-kontainer" data-toggle="modal" data-target="#updateModalKontainer" data-id="<?= $value->ID ?>" data-backdrop="static" data-keyboard="false">
                        <i class="dw dw-edit2"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-sec-kontainer" data-id="<?= $value->ID ?>"><i class="dw dw-delete-3"></i></button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>