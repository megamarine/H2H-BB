<div class="sidebar-menu">
    <ul id="accordion-menu">
        <li>
            <a href="<?= base_url('dashboard') ?>" class="dropdown-toggle no-arrow <?= !empty($sidebar) && $sidebar == 'dashboard' ? 'active' : '' ?>">
                <span class="micon bi bi-house"></span><span class="mtext">Dashboard</span>
            </a>
        </li>
        <?php
        if (access(1)) : ?>
            <li class="dropdown">
                <a class="dropdown-toggle">
                    <span class="micon bi bi-book"></span><span class="mtext">Dokumen Pabean</span>
                </a>
                <ul class="submenu">
                    <?php
                    if (access(1.1)) : ?>
                        <li><a href="<?= base_url('bc23') ?>" class="<?= !empty($sidebar) && $sidebar == 'bc23' ? 'active' : '' ?>">BC 2.3</a></li>
                    <?php endif ?>
                    <?php
                    if (access(1.2)) : ?>
                        <li><a href="<?= base_url('bc25') ?>" class="<?= !empty($sidebar) && $sidebar == 'bc25' ? 'active' : '' ?>">BC 2.5</a></li>
                    <?php endif ?>
                    <?php
                    if (access(1.3)) : ?>
                        <li><a href="<?= base_url('bc261') ?>" class="<?= !empty($sidebar) && $sidebar == 'bc261' ? 'active' : '' ?>">BC 2.6.1</a></li>
                    <?php endif ?>
                    <?php
                    if (access(1.4)) : ?>
                        <li><a href="<?= base_url('bc262') ?>" class="<?= !empty($sidebar) && $sidebar == 'bc262' ? 'active' : '' ?>">BC 2.6.2</a></li>
                    <?php endif ?>
                    <?php
                    if (access(1.5)) : ?>
                        <li><a href="<?= base_url('bc27') ?>" class="<?= !empty($sidebar) && $sidebar == 'bc27' ? 'active' : '' ?>">BC 2.7</a></li>
                    <?php endif ?>
                    <?php
                    if (access(1.6)) : ?>
                        <li><a href="<?= base_url('bc40') ?>" class="<?= !empty($sidebar) && $sidebar == 'bc40' ? 'active' : '' ?>">BC 4.0</a></li>
                    <?php endif ?>
                    <?php
                    if (access(1.7)) : ?>
                        <li><a href="<?= base_url('bc41') ?>" class="<?= !empty($sidebar) && $sidebar == 'bc41' ? 'active' : '' ?>">BC 4.1</a></li>
                    <?php endif ?>
                </ul>
            </li>
        <?php endif ?>
        <?php
        if (access(2)) : ?>
            <li class="dropdown">
                <a class="dropdown-toggle">
                    <span class="micon bi bi-list"></span><span class="mtext">Referensi</span>
                </a>
                <ul class="submenu">
                    <?php
                    if (access(2.1)) : ?>
                        <li><a href="<?= base_url('Ref_kantor') ?>" class="<?= !empty($sidebar) && $sidebar == 'ref_kantor' ? 'active' : '' ?>">Kantor Pabean</a></li>
                    <?php endif ?>
                    <?php
                    if (access(2.2)) : ?>
                        <li><a href="<?= base_url('Ref_jenistpb') ?>" class="<?= !empty($sidebar) && $sidebar == 'ref_jenistpb' ? 'active' : '' ?>">Jenis TPB</a></li>
                    <?php endif ?>
                    <?php
                    if (access(2.3)) : ?>
                        <li><a href="<?= base_url('Ref_jenisdokumen') ?>" class="<?= !empty($sidebar) && $sidebar == 'ref_jenisdokumen' ? 'active' : '' ?>">Jenis Dokumen</a></li>
                    <?php endif ?>
                    <?php
                    if (access(2.4)) : ?>
                        <li><a href="<?= base_url('Ref_tujuanpengiriman') ?>" class="<?= !empty($sidebar) && $sidebar == 'ref_tujuanpengiriman' ? 'active' : '' ?>">Tujuan Pengiriman</a></li>
                    <?php endif ?>
                </ul>
            </li>
        <?php endif ?>
        <?php
        if (access(3)) : ?>
            <li class="dropdown">
                <a class="dropdown-toggle">
                    <span class="micon bi bi-gear-fill"></span><span class="mtext">Settings</span>
                </a>
                <ul class="submenu">
                    <?php
                    if (access(3.1)) : ?>
                        <li><a href="<?= base_url('Aju') ?>" class="<?= !empty($sidebar) && $sidebar == 'aju' ? 'active' : '' ?>">Nomor Aju</a></li>
                    <?php endif ?>
                    <?php
                    if (access(3.2)) : ?>
                        <li><a href="<?= base_url('Users') ?>" class="<?= !empty($sidebar) && $sidebar == 'users' ? 'active' : '' ?>">Users</a></li>
                    <?php endif ?>
                    <?php
                    if (access(3.3)) : ?>
                        <li><a href="<?= base_url('Kantor') ?>" class="<?= !empty($sidebar) && $sidebar == 'kantor' ? 'active' : '' ?>">Kantor</a></li>
                    <?php endif ?>
                    <?php
                    if (access(3.4)) : ?>
                        <li><a href="<?= base_url('Vendor') ?>" class="<?= !empty($sidebar) && $sidebar == 'vendor' ? 'active' : '' ?>">Vendor</a></li>
                    <?php endif ?>
                    <?php
                    if (access(3.5)) : ?>
                        <li><a href="<?= base_url('Roles') ?>" class="<?= !empty($sidebar) && $sidebar == 'roles' ? 'active' : '' ?>">Roles</a></li>
                    <?php endif ?>
                    <?php
                    if (access(3.6)) : ?>
                        <li><a href="<?= base_url('Barang') ?>" class="<?= !empty($sidebar) && $sidebar == 'barang' ? 'active' : '' ?>">Barang</a></li>
                    <?php endif ?>
                </ul>
            </li>
        <?php endif ?>
        <?php
        if (access(4)) : ?>
            <li>
                <a href="<?= base_url('Report') ?>" class="dropdown-toggle no-arrow <?= !empty($sidebar) && $sidebar == 'report' ? 'active' : '' ?>">
                    <span class="micon bi bi-download"></span><span class="mtext">Report Excell</span>
                </a>
            </li>
        <?php endif ?>
        <?php
        if (user()->API_ACCESS == 0) : ?>
            <li>
                <a href="<?= base_url('Users/changePassword') ?>" class="dropdown-toggle no-arrow <?= !empty($sidebar) && $sidebar == 'password' ? 'active' : '' ?>">
                    <span class="micon bi bi-key"></span><span class="mtext">Change Password</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</div>