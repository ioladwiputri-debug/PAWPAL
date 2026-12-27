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

<style>
.pets-page {
    color: #24334b;
}

.pets-page .pets-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.pets-page .pets-heading h3 {
    margin: 0 0 7px;
    font-size: 25px;
    color: #183b68;
}

.pets-page .pets-heading p {
    margin: 0;
    color: #718096;
    font-size: 14px;
}

.pets-page .add-pet {
    background: #1b63c9;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 12px;
    font-weight: 600;
    display: inline-block;
    transition: .2s;
}

.pets-page .add-pet:hover {
    background: #164fa2;
    transform: translateY(-2px);
}

.pets-page .pets-card {
    background: white;
    border: 1px solid #e5edf7;
    border-radius: 17px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(31, 74, 125, .05);
}

.pets-page .table-wrap {
    width: 100%;
    overflow-x: auto;
}

.pets-page table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
}

.pets-page th {
    text-align: left;
    color: #718096;
    background: #f5f8fc;
    padding: 14px 12px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
}

.pets-page th:first-child {
    border-radius: 9px 0 0 9px;
}

.pets-page th:last-child {
    border-radius: 0 9px 9px 0;
}

.pets-page td {
    padding: 15px 12px;
    border-bottom: 1px solid #edf1f6;
    font-size: 14px;
    vertical-align: middle;
}

.pets-page tbody tr:last-child td {
    border-bottom: none;
}

.pets-page tbody tr:hover {
    background: #f9fbfe;
}

.pets-page .pet-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 180px;
}

.pets-page .pet-photo {
    width: 58px;
    height: 58px;
    object-fit: cover;
    border-radius: 13px;
    background: #edf4fc;
    flex-shrink: 0;
}

.pets-page .pet-placeholder {
    width: 58px;
    height: 58px;
    background: #edf4fc;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
    flex-shrink: 0;
}

.pets-page .pet-name {
    color: #243b5a;
    font-weight: 700;
    margin-bottom: 5px;
}

.pets-page .pet-breed {
    color: #8794a6;
    font-size: 12px;
}

.pets-page .status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #eaf3ff;
    color: #1b63c9;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.pets-page .actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.pets-page .action-btn {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.pets-page .edit-btn {
    background: #eaf3ff;
    color: #1b63c9;
}

.pets-page .edit-btn:hover {
    background: #d8e9ff;
}

.pets-page .delete-btn {
    background: #fff0ef;
    color: #d94343;
}

.pets-page .delete-btn:hover {
    background: #ffe0de;
}

.pets-page .empty-state {
    text-align: center;
    padding: 55px 20px;
}

.pets-page .empty-state .empty-icon {
    font-size: 45px;
    margin-bottom: 12px;
}

.pets-page .empty-state h4 {
    color: #243b5a;
    margin: 0 0 7px;
}

.pets-page .empty-state p {
    color: #8794a6;
    font-size: 13px;
    margin: 0;
}

@media (max-width: 650px) {
    .pets-page .pets-card {
        padding: 12px;
    }

    .pets-page .pets-heading h3 {
        font-size: 21px;
    }

    .pets-page .add-pet {
        width: 100%;
        text-align: center;
        box-sizing: border-box;
    }
}
</style>

<div class="pets-page">
    <div class="pets-heading">
        <div>
            <h3>Hewan Saya 🐾</h3>
            <p>Kelola profil dan informasi hewan yang berada di shelter.</p>
        </div>

        <a class="add-pet" href="<?= e(route('shelter.pets.create')) ?>">
            + Tambah Hewan
        </a>
    </div>

    <div class="pets-card">
        <div class="table-wrap">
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
                                <div class="pet-info">
                                    <?php if ($pet->photo): ?>
                                        <img
                                            class="pet-photo"
                                            src="<?= e(asset('storage/'.$pet->photo)) ?>"
                                            alt="Foto <?= e($pet->name) ?>"
                                        >
                                    <?php else: ?>
                                        <div class="pet-placeholder">
                                            <?= e($pet->emoji ?: '🐾') ?>
                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <div class="pet-name"><?= e($pet->name) ?></div>
                                        <div class="pet-breed">
                                            <?= e($pet->breed ?: 'Ras belum diisi') ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td><?= e($pet->category->name) ?></td>
                            <td><?= e($pet->age_label) ?></td>
                            <td><?= e($pet->gender_label) ?></td>

                            <td>
                                <span class="status">
                                    <?= e($pet->status) ?>
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a
                                        class="action-btn edit-btn"
                                        href="<?= e(route('shelter.pets.edit', $pet)) ?>"
                                    >
                                        Ubah
                                    </a>

                                    <form
                                        method="POST"
                                        action="<?= e(route('shelter.pets.destroy', $pet)) ?>"
                                        onsubmit="return confirm('Hapus <?= e($pet->name) ?>?')"
                                    >
                                        <?= csrf_field() ?>
                                        <?= method_field('DELETE') ?>

                                        <button class="action-btn delete-btn" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; if ($__empty): ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">🐾</div>
                                    <h4>Belum ada hewan</h4>
                                    <p>Tambahkan hewan pertama ke dalam shelter kamu.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
