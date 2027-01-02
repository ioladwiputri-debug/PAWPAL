<?php
$title = 'Dashboard - PAWPAL';

ob_start();
?>
    <a class="<?= request()->routeIs('dashboard') ? 'on' : '' ?>" href="<?= e(route('dashboard')) ?>">Dashboard</a>
    <a class="<?= request()->routeIs('profile.*') ? 'on' : '' ?>" href="<?= e(route('profile.edit')) ?>">Profil Saya</a>
    <a class="<?= request()->routeIs('settings.*') ? 'on' : '' ?>" href="<?= e(route('settings.edit')) ?>">Pengaturan</a>
<?php
$menu = ob_get_clean();

$total = $requests->count();
$diproses = $requests->whereIn('status', ['diajukan', 'diverifikasi', 'disetujui', 'meet_greet'])->count();
$selesai = $requests->where('status', 'selesai')->count();
$ditolak = $requests->where('status', 'ditolak')->count();

ob_start();
?>
    <div class="page-head adopter-head">
        <div>
            <h2>Halo, <?= e(auth()->user()->name) ?>! 🐾</h2>
            <p>Pantau perjalanan adopsi sahabat barumu di sini.</p>
        </div>
        <a class="btn" href="<?= e(route('pets.index')) ?>">Cari Sahabat Baru</a>
    </div>

    <div class="kpi adopter-kpi">
        <div>
            <span class="kpi-icon">📋</span>
            <b><?= e($total) ?></b>
            <span>Total Permohonan</span>
        </div>
        <div>
            <span class="kpi-icon">⏳</span>
            <b><?= e($diproses) ?></b>
            <span>Sedang Diproses</span>
        </div>
        <div>
            <span class="kpi-icon">🐾</span>
            <b><?= e($selesai) ?></b>
            <span>Adopsi Selesai</span>
        </div>
        <div>
            <span class="kpi-icon">❌</span>
            <b><?= e($ditolak) ?></b>
            <span>Permohonan Ditolak</span>
        </div>
    </div>

    <div class="history-heading">
        <div>
            <h3>Riwayat Permohonan</h3>
            <p>Daftar hewan yang pernah kamu ajukan untuk diadopsi.</p>
        </div>
        <span class="history-count"><?= e($total) ?> Permohonan</span>
    </div>

    <div class="wide history-table">
        <?php if ($requests->isEmpty()): ?>
            <div class="history-empty">
                <div class="empty-icon">🐶</div>
                <h3>Belum Ada Permohonan</h3>
                <p>Kamu belum mengajukan adopsi. Yuk, temukan sahabat baru!</p>
                <a class="btn" href="<?= e(route('pets.index')) ?>">Jelajahi Hewan</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Kode Permohonan</th>
                        <th>Nama Hewan</th>
                        <th>Status</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $r): ?>
                        <?php
                            $statusClass = match ($r->status) {
                                'diajukan', 'diverifikasi' => 'status-process',
                                'disetujui', 'meet_greet' => 'status-approved',
                                'selesai' => 'status-done',
                                'ditolak' => 'status-rejected',
                                default => 'status-process',
                            };

                            $statusLabel = match ($r->status) {
                                'meet_greet' => 'Meet & Greet',
                                default => ucfirst(str_replace('_', ' ', $r->status)),
                            };
                        ?>
                        <tr>
                            <td><b>#<?= e($r->code) ?></b></td>
                            <td>
                                <b><?= e($r->pet->name ?? '-') ?></b>
                            </td>
                            <td>
                                <span class="status-badge <?= e($statusClass) ?>">
                                    <?= e($statusLabel) ?>
                                </span>
                            </td>
                            <td><?= e($r->created_at->format('d/m/Y')) ?></td>
                            <td>
                                <a class="btn sm o" href="<?= e(route('adoptions.show', $r->code)) ?>">
                                    Lihat Progres
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
