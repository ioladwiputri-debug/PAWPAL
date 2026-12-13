<?php
$title = 'Hewan Saya - Shelter PAWPAL';
ob_start();
?>
    <a href="<?= e(route('shelter.dashboard')) ?>">Dashboard</a>
    <a class="on" href="<?= e(route('shelter.pets.index')) ?>">Hewan saya</a>
    <a href="<?= e(route('shelter.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('shelter.health.index')) ?>">Kesehatan</a>
    <a href="<?= e(route('shelter.schedule.index')) ?>">Jadwal</a>
    <a href="<?= e(route('shelter.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Hewan Saya</h3>
        <a class="btn" href="<?= e(route('shelter.pets.create')) ?>">Tambah Hewan</a>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Hewan</th>
                    <th>Kategori</th>
                    <th>Umur</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($pets as $pet): $__empty = false; ?>
                    <tr>
                        <td><b><?= e($pet->emoji) ?> <?= e($pet->name) ?></b></td>
                        <td><?= e($pet->category->name) ?></td>
                        <td><?= e($pet->age_label) ?></td>
                        <td><?= e($pet->gender_label) ?></td>
                        <td><span class="tag role"><?= e($pet->status) ?></span></td>
                        <td>
                            <div class="actions">
                                <a class="btn sm o" href="<?= e(route('shelter.pets.edit', $pet)) ?>">Ubah</a>
                                <form method="POST" action="<?= e(route('shelter.pets.destroy', $pet)) ?>"
                                      onsubmit="return confirm('Hapus <?= e($pet->name) ?>?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button class="btn sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="6" class="n">Belum ada hewan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
