<table class="table table-bordered table-striped" id="table-sec-dokumen">
    <thead>
        <tr>
            <th>SERI</th>
            <th>JENIS</th>
            <th>NOMOR</th>
            <th>TANGGAL</th>
            <th>FASILITAS</th>
            <!-- <th>IZIN</th>
            <th>KANTOR</th>
            <th>FILE</th> -->
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $value->SERI ?></td>
                <td><?= $value->KODE_DOKUMEN . '-' . $value->URAIAN_DOKUMEN ?></td>
                <td><?= $value->NOMOR_DOKUMEN ?></td>
                <td><?= date('d-m-Y', strtotime($value->TANGGAL_DOKUMEN)) ?></td>
                <td><?= $value->KODE_FASILITAS . '-' . $value->URAIAN_FASILITAS ?></td>
                <!-- <td>-</td>
                <td>-</td>
                <td>-</td> -->
                <td>
                    <button title="Edit Data" class="btn btn-warning btn-sm update-sec-dokumen" data-toggle="modal" data-target="#updateModal" data-backdrop="static" data-keyboard="false" data-id="<?= $value->ID ?>">
                        <i class="dw dw-edit2"></i>
                    </button>
                    <button title="Hapus Data" class="btn btn-danger btn-sm delete-sec-dokumen" data-id="<?= $value->ID ?>"><i class="dw dw-delete-3"></i></button>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>