<div class="pd-20 card-box">
    <button id="new-aju" data-id="<?= $nomoraju ?>" class="btn btn-primary btn-sm" style="float: right;"><i class="icon-copy fa fa-clipboard" aria-hidden="true"></i> New Aju</button>
    <div class="tab">
        <ul class="nav nav-tabs customtab" role="tablist">
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'header' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=header') ?>">Header</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'entitas' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=entitas') ?>">Entitas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'dokumen' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=dokumen') ?>">Dokumen</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'pengangkut' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=pengangkut') ?>">Pengangkut</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'kemasan' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=kemasan') ?>">Kemasan & Peti Kemas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'transaksi' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=transaksi') ?>">Transaksi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'barang' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=barang') ?>">Barang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'jaminan' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=jaminan') ?>">Jaminan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'pungutan' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=pungutan') ?>">Pungutan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'pernyataan' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=pernyataan') ?>">Pernyataan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_GET['sec'] == 'preview' ? 'active' : '' ?>" href="<?= base_url('bc262/addBc/' . $nomoraju . '?sec=preview') ?>">Preview</a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade active show" role="tabpanel">
                <div class="pd-20">
                    <?php $this->load->view($section_add) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var nomorAju = '<?= $nomoraju ?>';
</script>