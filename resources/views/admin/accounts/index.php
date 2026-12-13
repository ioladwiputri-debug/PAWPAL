<?php
$title = 'Daftar Akun - PAWPAL';
ob_start();
?>
    <a href="<?= e(route('admin.dashboard')) ?>">Dashboard</a>
    <a class="on" href="<?= e(route('admin.accounts.index')) ?>">Daftar Akun</a>
    <a href="<?= e(route('admin.categories.index')) ?>">Kategori</a>
    <a href="<?= e(route('admin.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('admin.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Daftar Akun</h3>
        <a class="btn" href="<?= e(route('admin.accounts.create')) ?>">Tambah Akun</a>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Permohonan</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($users as $u): $__empty = false; ?>
                    <tr>
                        <td><b><?= e($u->name) ?></b></td>
                        <td><?= e($u->email) ?></td>
                        <td><span class="tag role"><?= e($u->role) ?></span></td>
                        <td><?= e($u->adoption_requests_count) ?></td>
                        <td><?= e($u->created_at->format('d/m/Y')) ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn sm o" href="<?= e(route('admin.accounts.edit', $u)) ?>">Ubah</a>
                                <?php if ($u->id !== auth()->id()): ?>
                                    <form method="POST" action="<?= e(route('admin.accounts.destroy', $u)) ?>"
                                          onsubmit="return confirm('Hapus akun <?= e($u->name) ?>?')">
                                        <?= csrf_field() ?>
                                        <?= method_field('DELETE') ?>
                                        <button class="btn sm" type="submit">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="6" class="n">Belum ada akun.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
