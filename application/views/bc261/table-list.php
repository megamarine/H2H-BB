<table class="table table-bordered table-striped" id="table-list-doc">
    <thead>
        <tr>
            <th>No</th>
            <th>NOMOR AJU</th>
            <th>KODE DOKUMEN</th>
            <th>KODE KANTOR</th>
            <th>NOMOR DAFTAR</th>
            <th>TANGGAL DAFTAR</th>
            <th>STATUS</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $x = 1;
        foreach ($list as $key => $value) : ?>
            <tr>
                <td style="width: 5%;"><?= $x++ ?></td>
                <td style="width: 20%"><?= substr($value->NOMOR_AJU, 0, 6) . '-' . substr($value->NOMOR_AJU, 6, 6) . '-' . substr($value->NOMOR_AJU, 12, 8) . '-' . substr($value->NOMOR_AJU, 20, 6) ?></td>
                <td><?= $value->KODE_DOKUMEN ?></td>
                <td><?= $value->KODE_KANTOR . ' - ' . $value->URAIAN_KANTOR ?></td>
                <td><?= $value->NO_DAFTAR ?></td>
                <td><?= empty($value->TGL_DAFTAR) ? '' : date('Y-m-d', strtotime($value->TGL_DAFTAR)) ?></td>
                <td>
                    <?= empty($value->WAKTU_STATUS) ? '' : $value->KETERANGAN_STATUS . '<br>' ?>
                    <?= empty($value->NOMOR_RESPON) ? '' : $value->KETERANGAN_RESPON . ' (' . $value->NOMOR_RESPON . ')<br>' ?>
                </td>
                <td style="text-align: center;">
                    <?php
                    if ($value->ID_RESPONSE) { ?>
                        <i style="color:#142127!important; font-size: 30px;" class="icon-copy bi bi-send-check-fill" title="Send Portal Oke"></i>
                    <?php } ?>
                </td>
                <td style="width: 15%;">
                    <a href="<?= base_url('bc261/addBc/' . $value->NOMOR_AJU . '?sec=header') ?>" title="Update" class="btn btn-warning btn-sm"><i class="dw dw-edit2"></i></a>
                    <button title="Delete" class="btn btn-danger btn-sm hapus-dokumen" data-id="<?= $value->ID ?>"><i class="dw dw-delete-3"></i> </button>
                    <button type="button" title="Copy Aju" class="btn btn-info btn-sm copy-dokumen" data-id="<?= $value->ID ?>"><i class="dw dw-copy"></i></button>
                    <?php
                    if (user()->API_ACCESS == 1) :
                    ?>
                        <button type="button" title="Status" class="btn btn-secondary btn-sm detail-status" data-id="<?= $value->NOMOR_AJU ?>" data-toggle="modal" data-target="#detailModals">
                            <i class="icon-copy bi bi-cloud-arrow-down"></i>
                        </button>
                    <?php
                    endif;
                    ?>
                    <?php
                    if (!empty($value->NO_DAFTAR) && !empty($value->KODE_DOKUMEN999)) : ?>
                        <button type="button" title="Singkron Data" class="btn btn-primary btn-sm sinkronasi" data-id="<?= $value->NOMOR_AJU ?>" data-toggle="modal" data-target="#singkronasiModals"><i class="dw dw-cloud"></i></button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>