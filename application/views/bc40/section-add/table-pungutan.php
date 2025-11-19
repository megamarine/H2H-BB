<table class="table table-bordered table-striped" id="table-sec-pungutan">
    <thead>
        <tr>
            <th>PUNGUTAN</th>
            <th>DIBAYAR</th>
            <th>DITANGGUHKAN</th>
            <th>SUDAH DILUNASI</th>
            <th>DIBEBASKAN</th>
            <th>TIDAK DIPUNGUT</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $value->KODE_JENIS_PUNGUTAN ?></td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 1) {
                        echo number_format($value->NILAI_PUNGUTAN, 2);
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 3) {
                        echo number_format($value->NILAI_PUNGUTAN, 2);
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 7) {
                        echo number_format($value->NILAI_PUNGUTAN, 2);
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 5) {
                        echo number_format($value->NILAI_PUNGUTAN, 2);
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 6) {
                        echo number_format($value->NILAI_PUNGUTAN, 2);
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>