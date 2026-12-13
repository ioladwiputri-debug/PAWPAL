<?php
$title = 'Permohonan - Admin PAWPAL';
ob_start();
?>
    <a href="<?= e(route('admin.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('admin.accounts.index')) ?>">Daftar Akun</a>
    <a href="<?= e(route('admin.categories.index')) ?>">Kategori</a>
    <a class="on" href="<?= e(route('admin.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('admin.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Semua Permohonan</h3>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemohon</th>
                    <th>Hewan</th>
                    <th>Status</th>
                    <th>Diajukan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($requests as $r): $__empty = false; ?>
                    <tr>
                        <td><b>#<?= e($r->code) ?></b></td>
                        <td><?= e($r->applicant_name) ?></td>
                        <td><?= e($r->pet->name ?? '-') ?></td>
                        <td><span class="tag role"><?= e(str_replace('_', ' ', $r->status)) ?></span></td>
                        <td><?= e($r->created_at->format('d/m/Y')) ?></td>
                        <td><a class="btn sm o" href="<?= e(route('adoptions.show', $r->code)) ?>">Lihat</a></td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="6" class="n">Belum ada permohonan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
