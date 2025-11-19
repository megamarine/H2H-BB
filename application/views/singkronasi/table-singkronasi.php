<div class="row">
    <div class="col-md-12">
        <h6>1.DOCP</h6>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>DOCP</th>
                    <th>DATE</th>
                    <th>JNSP</th>
                    <th>OMS</th>
                    <th>CHTIME</th>
                    <th>PERIOD</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $docp->docp ?></td>
                    <td><?= $docp->date ?></td>
                    <td><?= $docp->jnsp ?></td>
                    <td><?= $docp->oms ?></td>
                    <td><?= $docp->chtime ?></td>
                    <td><?= $docp->period ?></td>
                </tr>
            </tbody>
        </table>
        <h6>2.DOCPD</h6>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>DOCP</th>
                    <th>NO.DOC</th>
                    <th>DATE.DOC</th>
                    <th>NO.BC</th>
                    <th>NOPEN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $docpd->docp ?></td>
                    <td><?= $docpd->nodoc ?></td>
                    <td><?= $docpd->datedoc ?></td>
                    <td><?= $docpd->no_bc ?></td>
                    <td><?= $docpd->nopen ?></td>
                </tr>
            </tbody>
        </table>
        <h6>3.BC Masuk</h6>
        <table class="table table-bordered table-responsive">
            <thead>
                <tr>
                    <th>JENIS</th>
                    <th>NO.DOC</th>
                    <th>NOPEN</th>
                    <th>DATEDOC</th>
                    <th>LPB</th>
                    <th>LPBDATE</th>
                    <th>SUPPLIER</th>
                    <th>INV</th>
                    <th>REMARK</th>
                    <th>QTY</th>
                    <th>UNIT</th>
                    <th>VAL</th>
                    <th>SUB</th>
                    <th>NO.SPB</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($bcmasuk as $key => $value) : ?>
                    <tr>
                        <td style="vertical-align: top;"><?= $value->jenis ?></td>
                        <td style="vertical-align: top;"><?= $value->nodoc ?></td>
                        <td style="vertical-align: top;"><?= $value->nopen ?></td>
                        <td style="vertical-align: top;"><?= $value->datedoc ?></td>
                        <td style="vertical-align: top;"><?= $value->lpb ?></td>
                        <td style="vertical-align: top;"><?= $value->lpbdate ?></td>
                        <td style="vertical-align: top;"><?= $value->supplier ?></td>
                        <td style="vertical-align: top;"><?= $value->inv ?></td>
                        <td style="vertical-align: top;"><?= $value->remark ?></td>
                        <td style="vertical-align: top;"><?= $value->qty ?></td>
                        <td style="vertical-align: top;"><?= $value->unit ?></td>
                        <td style="vertical-align: top;"><?= $value->val ?></td>
                        <td style="vertical-align: top;"><?= $value->sub ?></td>
                        <td style="vertical-align: top;"><?= $value->no_spb ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <h6>4.BC Keluar</h6>
        <table class="table table-bordered table-responsive">
            <thead>
                <tr>
                    <th>JENIS</th>
                    <th>NO.DOC</th>
                    <th>NOPEN</th>
                    <th>DATEDOC</th>
                    <th>SJH</th>
                    <th>SJHDATE</th>
                    <th>QTY</th>
                    <th>INV</th>
                    <th>REMARK</th>
                    <th>QTY1</th>
                    <th>UNIT</th>
                    <th>VAL</th>
                    <th>SUPPLIER</th>
                    <th>FORM</th>
                    <th>LOC</th>
                    <th>SUB</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($bckeluar as $key => $value) : ?>
                    <tr>
                        <td style="vertical-align: top;"><?= $value->jenis ?></td>
                        <td style="vertical-align: top;"><?= $value->nodoc ?></td>
                        <td style="vertical-align: top;"><?= $value->nopen ?></td>
                        <td style="vertical-align: top;"><?= $value->datedoc ?></td>
                        <td style="vertical-align: top;"><?= $value->sjh ?></td>
                        <td style="vertical-align: top;"><?= $value->sjhdate ?></td>
                        <td style="vertical-align: top;"><?= $value->qty ?></td>
                        <td style="vertical-align: top;"><?= $value->inv ?></td>
                        <td style="vertical-align: top;"><?= $value->remark ?></td>
                        <td style="vertical-align: top;"><?= $value->qty1 ?></td>
                        <td style="vertical-align: top;"><?= $value->unit ?></td>
                        <td style="vertical-align: top;"><?= $value->val ?></td>
                        <td style="vertical-align: top;"><?= $value->supplier ?></td>
                        <td style="vertical-align: top;"><?= $value->form ?></td>
                        <td style="vertical-align: top;"><?= $value->loc ?></td>
                        <td style="vertical-align: top;"><?= $value->sub ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>