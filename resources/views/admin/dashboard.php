<?php
$title = 'Dashboard Admin - PAWPAL';
ob_start();
?>
    <a class="<?= request()->routeIs('admin.dashboard') ? 'on' : '' ?>" href="<?= e(route('admin.dashboard')) ?>">Dashboard</a>
    <a class="<?= request()->routeIs('admin.accounts.*') ? 'on' : '' ?>" href="<?= e(route('admin.accounts.index')) ?>">Daftar Akun</a>
    <a class="<?= request()->routeIs('admin.categories.*') ? 'on' : '' ?>" href="<?= e(route('admin.categories.index')) ?>">Kategori</a>
    <a class="<?= request()->routeIs('admin.requests.*') ? 'on' : '' ?>" href="<?= e(route('admin.requests.index')) ?>">Permohonan</a>
    <a class="<?= request()->routeIs('admin.reports.*') ? 'on' : '' ?>" href="<?= e(route('admin.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Dashboard Admin</h3>
        <a class="btn" href="<?= e(route('admin.accounts.create')) ?>">Tambah Akun</a>
    </div>

    <div class="kpi">
        <div><b><?= e($stats['users']) ?></b>Total akun</div>
        <div><b><?= e($stats['pets']) ?></b>Total hewan</div>
        <div><b><?= e($stats['pending']) ?></b>Permohonan</div>
        <div><b><?= e($stats['adoptions']) ?></b>Total adopsi</div>
    </div>

    <h3 style="margin:20px 0 10px">Akun terbaru</h3>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentUsers as $u): ?>
                    <tr>
                        <td><b><?= e($u->name) ?></b></td>
                        <td><?= e($u->email) ?></td>
                        <td><span class="tag role"><?= e($u->role) ?></span></td>
                        <td><a class="btn sm o" href="<?= e(route('admin.accounts.edit', $u)) ?>">Ubah</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:14px"><a class="btn o" href="<?= e(route('admin.accounts.index')) ?>">Lihat semua akun</a></p>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
