<table class="table table-bordered table-striped" id="table-sec-pungutan">
    <thead>
        <tr>
            <th>PUNGUTAN</th>
            <th>DIJAMINKAN</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($list as $key => $value) : ?>
            <tr>
                <td><?= $value->KODE_JENIS_PUNGUTAN ?></td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 8) {
                        echo number_format($value->NILAI_PUNGUTAN, 2);
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF != 8) {
                        echo "0.00";
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>