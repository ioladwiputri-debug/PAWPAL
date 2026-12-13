<?php
$title = 'Dashboard - PAWPAL';
ob_start();
?>
    <a class="<?= request()->routeIs('dashboard') ? 'on' : '' ?>" href="<?= e(route('dashboard')) ?>">Dashboard</a>
    <a class="<?= request()->routeIs('profile.*') ? 'on' : '' ?>" href="<?= e(route('profile.edit')) ?>">Profile</a>
    <a class="<?= request()->routeIs('settings.*') ? 'on' : '' ?>" href="<?= e(route('settings.edit')) ?>">Pengaturan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Halo, <?= e(auth()->user()->name) ?>!</h3>
        <a class="btn" href="<?= e(route('pets.index')) ?>">Cari sahabat baru</a>
    </div>

    <div class="kpi">
        <div><b><?= e($requests->count()) ?></b>Total permohonan</div>
        <div><b><?= e($requests->whereIn('status', ['diajukan', 'diverifikasi'])->count()) ?></b>Diproses</div>
        <div><b><?= e($requests->where('status', 'selesai')->count()) ?></b>Selesai</div>
        <div><b><?= e($requests->where('status', 'ditolak')->count()) ?></b>Ditolak</div>
    </div>

    <h3 id="permohonan" style="margin:20px 0 10px">Permohonan saya</h3>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Hewan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($requests as $r): $__empty = false; ?>
                    <tr>
                        <td><b>#<?= e($r->code) ?></b></td>
                        <td><?= e($r->pet->name ?? '-') ?></td>
                        <td><span class="tag role"><?= e(str_replace('_', ' ', $r->status)) ?></span></td>
                        <td><?= e($r->created_at->format('d/m/Y')) ?></td>
                        <td><a class="btn sm o" href="<?= e(route('adoptions.show', $r->code)) ?>">Lihat progres</a></td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="5" class="n">Belum ada permohonan. Yuk cari sahabat baru!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
