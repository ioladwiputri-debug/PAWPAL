<?php
$title = 'Kategori - Admin PAWPAL';
ob_start();
?>
    <a href="<?= e(route('admin.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('admin.accounts.index')) ?>">Daftar Akun</a>
    <a class="on" href="<?= e(route('admin.categories.index')) ?>">Kategori</a>
    <a href="<?= e(route('admin.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('admin.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Kategori</h3>
        <div class="actions">
            <a class="btn o" href="<?= e(route('admin.dashboard')) ?>">&larr; Kembali ke Dashboard</a>
            <a class="btn" href="<?= e(route('admin.categories.create')) ?>">Tambah Kategori</a>
        </div>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($categories as $c): $__empty = false; ?>
                    <tr>
                        <td><b><?= e($c->name) ?></b></td>
                        <td>
                            <div class="actions">
                                <a href="<?= e(route('admin.categories.edit', $c)) ?>" class="btn sm o">Ubah</a>
                                <form action="<?= e(route('admin.categories.destroy', $c)) ?>" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button class="btn sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="2" class="n">Belum ada kategori.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
