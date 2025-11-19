<table class="table table-bordered table-striped mt-4">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Proses</th>
            <th>Keterangan</th>
            <th>Waktu Proses</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($detail as $key => $value) : ?>
            <tr>
                <td style="text-align: center;"><?= $no++ ?></td>
                <td><?= $value->kodeProses ?></td>
                <td><?= $value->keterangan ?></td>
                <td><?= $value->waktuStatus ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>