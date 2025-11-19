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
                        $totalharga = $value->NILAI_PUNGUTAN;
                        $totalharga = ceil($totalharga);
                        if (substr($totalharga, -3) > 499) {
                            $total_harga = round($totalharga, -3);
                        } else {
                            $total_harga = round($totalharga, -3) + 1000;
                        }

                        echo number_format($total_harga, 2, ',', '.');
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 3) {
                        $totalharga = $value->NILAI_PUNGUTAN;
                        $totalharga = ceil($totalharga);
                        if (substr($totalharga, -3) > 499) {
                            $total_harga = round($totalharga, -3);
                        } else {
                            $total_harga = round($totalharga, -3) + 1000;
                        }

                        echo number_format($total_harga, 2, ',', '.');
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 7) {
                        $totalharga = $value->NILAI_PUNGUTAN;
                        $totalharga = ceil($totalharga);
                        if (substr($totalharga, -3) > 499) {
                            $total_harga = round($totalharga, -3);
                        } else {
                            $total_harga = round($totalharga, -3) + 1000;
                        }

                        echo number_format($total_harga, 2, ',', '.');
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 5) {
                        $totalharga = $value->NILAI_PUNGUTAN;
                        $totalharga = ceil($totalharga);
                        if (substr($totalharga, -3) > 499) {
                            $total_harga = round($totalharga, -3);
                        } else {
                            $total_harga = round($totalharga, -3) + 1000;
                        }

                        echo number_format($total_harga, 2, ',', '.');
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($value->KODE_FASILITAS_TARIF == 6) {
                        $totalharga = $value->NILAI_PUNGUTAN;
                        $totalharga = ceil($totalharga);
                        if (substr($totalharga, -3) > 499) {
                            $total_harga = round($totalharga, -3);
                        } else {
                            $total_harga = round($totalharga, -3) + 1000;
                        }

                        echo number_format($total_harga, 2, ',', '.');
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>