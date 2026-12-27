<?php
$title = 'Dashboard Shelter - PAWPAL';
ob_start();
?>
    <a class="on" href="<?= e(route('shelter.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('shelter.pets.index')) ?>">Hewan saya</a>
    <a href="<?= e(route('shelter.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('shelter.health.index')) ?>">Kesehatan</a>
    <a href="<?= e(route('shelter.schedule.index')) ?>">Jadwal</a>
    <a href="<?= e(route('shelter.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>

<style>
.shelter-dashboard {
    color: #24344b;
}

.shelter-dashboard .welcome {
    background: linear-gradient(120deg, #1b63c9, #438be8);
    color: white;
    padding: 30px;
    border-radius: 18px;
    margin-bottom: 25px;
    position: relative;
    overflow: hidden;
}

.shelter-dashboard .welcome h2 {
    font-size: 25px;
    margin: 0 0 9px;
}

.shelter-dashboard .welcome p {
    margin: 0;
    opacity: .9;
    font-size: 14px;
}

.shelter-dashboard .welcome .welcome-label {
    display: inline-block;
    background: rgba(255,255,255,.18);
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    margin-bottom: 12px;
}

.shelter-dashboard .kpi {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 28px;
}

.shelter-dashboard .stat-card {
    background: #fff;
    padding: 21px;
    border-radius: 16px;
    border: 1px solid #e8edf5;
    box-shadow: 0 4px 14px rgba(28, 63, 110, .05);
}

.shelter-dashboard .stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.shelter-dashboard .stat-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-size: 20px;
    background: #eaf2ff;
}

.shelter-dashboard .stat-number {
    font-size: 29px;
    font-weight: 750;
    color: #1b63c9;
    display: block;
    margin-bottom: 5px;
}

.shelter-dashboard .stat-label {
    font-size: 13px;
    color: #748198;
}

.shelter-dashboard .section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.shelter-dashboard .section-heading h3 {
    margin: 0;
    font-size: 19px;
    color: #24344b;
}

.shelter-dashboard .section-heading p {
    color: #8995a8;
    font-size: 13px;
    margin: 5px 0 0;
}

.shelter-dashboard .request-panel {
    background: white;
    border: 1px solid #e8edf5;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(28, 63, 110, .04);
}

.shelter-dashboard .request-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 19px 21px;
    border-bottom: 1px solid #edf0f5;
}

.shelter-dashboard .request-item:last-child {
    border-bottom: none;
}

.shelter-dashboard .request-info {
    display: flex;
    align-items: center;
    gap: 13px;
}

.shelter-dashboard .request-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    background: #fff5d9;
    border-radius: 13px;
    font-size: 20px;
    flex-shrink: 0;
}

.shelter-dashboard .request-name {
    font-weight: 700;
    font-size: 14px;
    color: #29384e;
}

.shelter-dashboard .request-pet {
    color: #8591a3;
    font-size: 13px;
    margin-top: 5px;
}

.shelter-dashboard .request-actions {
    display: flex;
    gap: 8px;
}

.shelter-dashboard .request-actions form {
    margin: 0;
}

.shelter-dashboard .action-btn {
    padding: 9px 14px;
    border: none;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 650;
    cursor: pointer;
}

.shelter-dashboard .approve-btn {
    background: #e5f6ec;
    color: #23864b;
}

.shelter-dashboard .reject-btn {
    background: #fff0ef;
    color: #d64b43;
}

.shelter-dashboard .empty-state {
    padding: 35px 20px;
    text-align: center;
    color: #8995a8;
}

.shelter-dashboard .empty-icon {
    font-size: 35px;
    margin-bottom: 10px;
}

@media (max-width: 850px) {
    .shelter-dashboard .kpi {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 560px) {
    .shelter-dashboard .welcome {
        padding: 22px;
    }

    .shelter-dashboard .welcome h2 {
        font-size: 21px;
    }

    .shelter-dashboard .request-item {
        align-items: flex-start;
        flex-direction: column;
    }

    .shelter-dashboard .request-actions {
        width: 100%;
    }

    .shelter-dashboard .action-btn {
        flex: 1;
    }
}
</style>

<div class="shelter-dashboard">

    <div class="welcome">
        <span class="welcome-label">🐾 SHELTER DASHBOARD</span>
        <h2>Halo, <?= e($shelter->name ?? 'Shelter Paw') ?>!</h2>
        <p>Selamat datang kembali. Yuk, pantau dan kelola hewan-hewan yang menunggu rumah baru.</p>
    </div>

    <div class="kpi">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total seluruh hewan</span>
                <span class="stat-icon">🐾</span>
            </div>
            <b class="stat-number"><?= e($total) ?></b>
            <span class="stat-label">Hewan terdaftar</span>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Hewan tersedia</span>
                <span class="stat-icon">🏡</span>
            </div>
            <b class="stat-number"><?= e($available) ?></b>
            <span class="stat-label">Siap menemukan keluarga</span>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Permohonan masuk</span>
                <span class="stat-icon">📩</span>
            </div>
            <b class="stat-number"><?= e($pending) ?></b>
            <span class="stat-label">Perlu ditinjau</span>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Adopsi bulan ini</span>
                <span class="stat-icon">💛</span>
            </div>
            <b class="stat-number"><?= e($adoptedThisMonth) ?></b>
            <span class="stat-label">Hewan menemukan rumah</span>
        </div>

    </div>

    <div class="section-heading">
        <div>
            <h3>📬 Permohonan masuk</h3>
            <p>Periksa dan kelola permohonan calon adopter.</p>
        </div>
    </div>

    <div class="request-panel">

        <?php $__empty = true; foreach ($requests as $r): $__empty = false; ?>

            <div class="request-item">

                <div class="request-info">
                    <div class="request-icon">🐶</div>

                    <div>
                        <div class="request-name">
                            <?= e($r->applicant_name) ?>
                        </div>

                        <div class="request-pet">
                            Mengajukan adopsi:
                            <?= e($r->pet->name ?? 'Hewan') ?>
                        </div>
                    </div>
                </div>

                <div class="request-actions">

                    <form method="POST" action="<?= e(route('shelter.approve', $r)) ?>">
                        <?= csrf_field() ?>
                        <button class="action-btn approve-btn" type="submit">
                            ✓ Setujui
                        </button>
                    </form>

                    <form method="POST" action="<?= e(route('shelter.reject', $r)) ?>">
                        <?= csrf_field() ?>
                        <button class="action-btn reject-btn" type="submit">
                            ✕ Tolak
                        </button>
                    </form>

                </div>

            </div>

        <?php endforeach; if ($__empty): ?>

            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <b>Belum ada permohonan masuk</b>
                <p>Permohonan dari calon adopter akan muncul di sini.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
