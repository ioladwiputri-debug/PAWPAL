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
        <div>
            <h3>Hewan Saya 🐾</h3>
            <p>Kelola profil dan informasi hewan yang berada di shelter.</p>
        </div>
        <a class="btn" href="<?= e(route('shelter.pets.create')) ?>">+ Tambah Hewan</a>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Foto & Hewan</th>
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
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <?php if ($pet->photo): ?>
                                    <img
                                        src="<?= e(asset('storage/'.$pet->photo)) ?>"
                                        alt="Foto <?= e($pet->name) ?>"
                                        style="width:65px;height:65px;object-fit:cover;border-radius:12px"
                                    >
                                <?php else: ?>
                                    <div style="width:65px;height:65px;background:#f1f5f9;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:28px">
                                        <?= e($pet->emoji ?: '🐾') ?>
                                    </div>
                                <?php endif; ?>

                                <div>
                                    <b><?= e($pet->name) ?></b>
                                    <div style="font-size:12px;color:#777">
                                        <?= e($pet->breed ?: 'Ras belum diisi') ?>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td><?= e($pet->category->name) ?></td>
                        <td><?= e($pet->age_label) ?></td>
                        <td><?= e($pet->gender_label) ?></td>

                        <td>
                            <span class="tag role">
                                <?= e($pet->status) ?>
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a class="btn sm o"
                                   href="<?= e(route('shelter.pets.edit', $pet)) ?>">
                                    Ubah
                                </a>

                                <form method="POST"
                                      action="<?= e(route('shelter.pets.destroy', $pet)) ?>"
                                      onsubmit="return confirm('Hapus <?= e($pet->name) ?>?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button class="btn sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr>
                        <td colspan="6" class="n">
                            <div style="padding:25px;text-align:center">
                                <div style="font-size:40px">🐾</div>
                                <b>Belum ada hewan</b>
                                <p>Tambahkan hewan pertama ke dalam shelter kamu.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
