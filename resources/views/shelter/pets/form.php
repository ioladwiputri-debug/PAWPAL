<?php
$title = ($pet->exists ? 'Ubah' : 'Tambah').' Hewan - Shelter PAWPAL';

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
.pet-form-page {
    color: #263b56;
}

.pet-form-page .form-heading {
    margin-bottom: 22px;
}

.pet-form-page .form-heading h3 {
    margin: 0 0 7px;
    color: #183b68;
    font-size: 25px;
}

.pet-form-page .form-heading p {
    margin: 0;
    color: #7b899b;
    font-size: 14px;
}

.pet-form-page .form-card {
    background: #fff;
    border: 1px solid #e5edf7;
    border-radius: 17px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(31, 74, 125, .05);
}

.pet-form-page .form-section {
    margin-bottom: 25px;
}

.pet-form-page .section-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 17px;
    color: #214b7c;
    font-size: 16px;
    font-weight: 700;
}

.pet-form-page .section-title span {
    background: #edf4ff;
    padding: 9px;
    border-radius: 10px;
}

.pet-form-page .form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 17px;
}

.pet-form-page label {
    display: block;
    margin-bottom: 8px;
    color: #40536d;
    font-size: 13px;
    font-weight: 600;
}

.pet-form-page input:not([type="checkbox"]),
.pet-form-page select,
.pet-form-page textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #dce5f0;
    border-radius: 10px;
    padding: 12px 13px;
    background: #fbfcfe;
    color: #263b56;
    font: inherit;
    font-size: 13px;
    outline: none;
    transition: .2s;
}

.pet-form-page input:focus,
.pet-form-page select:focus,
.pet-form-page textarea:focus {
    border-color: #4385d8;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(27, 99, 201, .09);
}

.pet-form-page textarea {
    resize: vertical;
    min-height: 125px;
}

.pet-form-page .photo-area {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 17px;
    border: 1px dashed #b8cce5;
    border-radius: 13px;
    background: #f8fbff;
}

.pet-form-page .photo-preview {
    width: 125px;
    height: 125px;
    object-fit: cover;
    border-radius: 13px;
    background: #eaf2fc;
}

.pet-form-page .photo-placeholder {
    width: 125px;
    height: 125px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 43px;
    background: #eaf2fc;
    border-radius: 13px;
}

.pet-form-page .photo-input {
    flex: 1;
    min-width: 190px;
}

.pet-form-page .photo-input input {
    margin-top: 8px;
}

.pet-form-page small {
    display: block;
    margin-top: 7px;
    color: #8997a9;
    font-size: 11px;
}

.pet-form-page .error-message {
    color: #d94343;
    font-size: 12px;
    margin-top: 6px;
}

.pet-form-page .section-divider {
    border: 0;
    border-top: 1px solid #edf1f6;
    margin: 24px 0;
}

.pet-form-page .health-option {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f5f9ff;
    border: 1px solid #e2ebf6;
    padding: 14px;
    border-radius: 11px;
}

.pet-form-page .health-option label {
    margin: 0;
    cursor: pointer;
}

.pet-form-page .health-option input {
    width: 17px;
    height: 17px;
    accent-color: #1b63c9;
}

.pet-form-page .health-note {
    color: #8290a2;
    font-size: 12px;
    margin-top: 10px;
}

.pet-form-page .form-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    padding-top: 20px;
    border-top: 1px solid #edf1f6;
}

.pet-form-page .save-btn,
.pet-form-page .cancel-btn {
    display: inline-block;
    border: 0;
    border-radius: 10px;
    padding: 12px 19px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.pet-form-page .save-btn {
    background: #1b63c9;
    color: #fff;
}

.pet-form-page .save-btn:hover {
    background: #164fa2;
}

.pet-form-page .cancel-btn {
    background: #edf2f8;
    color: #53657c;
}

@media (max-width: 650px) {
    .pet-form-page .form-card {
        padding: 16px;
    }

    .pet-form-page .form-row {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .pet-form-page .form-heading h3 {
        font-size: 21px;
    }

    .pet-form-page .photo-area {
        align-items: flex-start;
    }

    .pet-form-page .form-actions a,
    .pet-form-page .form-actions button {
        flex: 1;
        text-align: center;
    }
}
</style>

<div class="pet-form-page">

    <div class="form-heading">
        <h3><?= $pet->exists ? 'Ubah' : 'Tambah' ?> Hewan 🐾</h3>
        <p>Lengkapi profil agar calon adopter bisa mengenal hewan lebih dekat.</p>
    </div>

    <form class="form-card"
          method="POST"
          enctype="multipart/form-data"
          action="<?= e($pet->exists ? route('shelter.pets.update', $pet) : route('shelter.pets.store')) ?>">

        <?= csrf_field() ?>

        <?php if ($pet->exists): ?>
            <?= method_field('PUT') ?>
        <?php endif; ?>

        <div class="form-section">
            <div class="section-title">
                <span>📸</span> Foto Profil Hewan
            </div>

            <div class="photo-area">
                <?php if ($pet->photo): ?>
                    <img class="photo-preview"
                         src="<?= e(asset('storage/'.$pet->photo)) ?>"
                         alt="Foto <?= e($pet->name) ?>">
                <?php else: ?>
                    <div class="photo-placeholder">🐾</div>
                <?php endif; ?>

                <div class="photo-input">
                    <label for="photo">Pilih foto hewan</label>
                    <input id="photo" type="file" name="photo"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>

                    <?php if ($errors->has('photo')): ?>
                        <div class="error-message"><?= e($errors->first('photo')) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <div class="form-section">
            <div class="section-title">
                <span>🐶</span> Informasi Dasar
            </div>

            <div class="form-row">
                <div>
                    <label for="name">Nama hewan</label>
                    <input id="name" name="name"
                           value="<?= e(old('name', $pet->name)) ?>"
                           placeholder="Contoh: Mochi">

                    <?php if ($errors->has('name')): ?>
                        <div class="error-message"><?= e($errors->first('name')) ?></div>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id">
                        <option value="">Pilih kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category->id) ?>"
                                <?= old('category_id', $pet->category_id) == $category->id ? 'selected' : '' ?>>
                                <?= e($category->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if ($errors->has('category_id')): ?>
                        <div class="error-message"><?= e($errors->first('category_id')) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label for="breed">Ras hewan</label>
                    <input id="breed" name="breed"
                           value="<?= e(old('breed', $pet->breed)) ?>"
                           placeholder="Contoh: Persia, Anggora">

                    <?php if ($errors->has('breed')): ?>
                        <div class="error-message"><?= e($errors->first('breed')) ?></div>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="age_months">Umur (bulan)</label>
                    <input id="age_months" type="number" name="age_months"
                           min="1" value="<?= e(old('age_months', $pet->age_months)) ?>"
                           placeholder="Contoh: 12">

                    <?php if ($errors->has('age_months')): ?>
                        <div class="error-message"><?= e($errors->first('age_months')) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label for="gender">Jenis kelamin</label>
                    <select id="gender" name="gender">
                        <option value="male" <?= old('gender', $pet->gender) === 'male' ? 'selected' : '' ?>>
                            Laki-laki
                        </option>
                        <option value="female" <?= old('gender', $pet->gender) === 'female' ? 'selected' : '' ?>>
                            Perempuan
                        </option>
                    </select>

                    <?php if ($errors->has('gender')): ?>
                        <div class="error-message"><?= e($errors->first('gender')) ?></div>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="status">Status adopsi</label>
                    <select id="status" name="status">
                        <?php foreach (['tersedia', 'diproses', 'teradopsi'] as $status): ?>
                            <option value="<?= e($status) ?>"
                                <?= old('status', $pet->status) === $status ? 'selected' : '' ?>>
                                <?= e(ucfirst($status)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if ($errors->has('status')): ?>
                        <div class="error-message"><?= e($errors->first('status')) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label for="emoji">Emoji profil</label>
                    <input id="emoji" name="emoji"
                           value="<?= e(old('emoji', $pet->emoji)) ?>"
                           placeholder="🐱">

                    <?php if ($errors->has('emoji')): ?>
                        <div class="error-message"><?= e($errors->first('emoji')) ?></div>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="entered_at">Tanggal masuk shelter</label>
                    <input id="entered_at" type="date" name="entered_at"
                           value="<?= e(old('entered_at', $pet->entered_at?->format('Y-m-d'))) ?>">

                    <?php if ($errors->has('entered_at')): ?>
                        <div class="error-message"><?= e($errors->first('entered_at')) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <div class="form-section">
            <div class="section-title">
                <span>💚</span> Kondisi Kesehatan
            </div>

            <div class="health-option">
                <input id="steril" type="checkbox" name="steril" value="1"
                    <?= old('steril', $pet->steril) ? 'checked' : '' ?>>
                <label for="steril">Sudah steril</label>
            </div>

            <p class="health-note">
                Informasi kesehatan tambahan dapat dikelola melalui menu Kesehatan.
            </p>
        </div>

        <hr class="section-divider">

        <div class="form-section">
            <div class="section-title">
                <span>📝</span> Deskripsi Hewan
            </div>

            <label for="description">Cerita dan karakter hewan</label>
            <textarea id="description" name="description" rows="5"
                      placeholder="Ceritakan karakter, kebiasaan, makanan favorit, dan kondisi hewan..."><?= e(old('description', $pet->description)) ?></textarea>

            <?php if ($errors->has('description')): ?>
                <div class="error-message"><?= e($errors->first('description')) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button class="save-btn" type="submit">
                <?= $pet->exists ? 'Simpan Perubahan' : 'Tambah Hewan' ?>
            </button>

            <a class="cancel-btn" href="<?= e(route('shelter.pets.index')) ?>">
                Batal
            </a>
        </div>

    </form>
</div>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
