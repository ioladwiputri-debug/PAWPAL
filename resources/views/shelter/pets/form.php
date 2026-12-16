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

<div class="page-head">
    <div>
        <h3><?= $pet->exists ? 'Ubah' : 'Tambah' ?> Hewan 🐾</h3>
        <p>Lengkapi informasi profil hewan agar calon adopter mengenalnya.</p>
    </div>
</div>

<form class="f form-wrap"
      method="POST"
      enctype="multipart/form-data"
      action="<?= e($pet->exists ? route('shelter.pets.update', $pet) : route('shelter.pets.store')) ?>">

    <?= csrf_field() ?>

    <?php if ($pet->exists): ?>
        <?= method_field('PUT') ?>
    <?php endif; ?>

    <h4>📸 Foto Profil Hewan</h4>

    <?php if ($pet->photo): ?>
        <div style="margin:15px 0">
            <img src="<?= e(asset('storage/'.$pet->photo)) ?>"
                 alt="Foto <?= e($pet->name) ?>"
                 style="width:160px;height:160px;object-fit:cover;border-radius:16px">
        </div>
    <?php else: ?>
        <div style="font-size:45px;margin:12px 0">🐾</div>
    <?php endif; ?>

    <label for="photo">Pilih foto hewan</label>
    <input id="photo" type="file" name="photo"
           accept=".jpg,.jpeg,.png,.webp">

    <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>

    <?php if ($errors->has('photo')): ?>
        <div class="err"><?= e($errors->first('photo')) ?></div>
    <?php endif; ?>

    <hr>

    <h4>🐶 Informasi Dasar</h4>

    <div class="form-row">
        <div>
            <label for="name">Nama hewan</label>
            <input id="name" name="name"
                   value="<?= e(old('name', $pet->name)) ?>"
                   placeholder="Contoh: Mochi">
            <?php if ($errors->has('name')): ?>
                <div class="err"><?= e($errors->first('name')) ?></div>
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
                <div class="err"><?= e($errors->first('category_id')) ?></div>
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
                <div class="err"><?= e($errors->first('breed')) ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="age_months">Umur (bulan)</label>
            <input id="age_months" type="number" name="age_months"
                   min="1" value="<?= e(old('age_months', $pet->age_months)) ?>"
                   placeholder="Contoh: 12">
            <?php if ($errors->has('age_months')): ?>
                <div class="err"><?= e($errors->first('age_months')) ?></div>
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
                <div class="err"><?= e($errors->first('gender')) ?></div>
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
                <div class="err"><?= e($errors->first('status')) ?></div>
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
                <div class="err"><?= e($errors->first('emoji')) ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="entered_at">Tanggal masuk shelter</label>
            <input id="entered_at" type="date" name="entered_at"
                   value="<?= e(old('entered_at', $pet->entered_at?->format('Y-m-d'))) ?>">
            <?php if ($errors->has('entered_at')): ?>
                <div class="err"><?= e($errors->first('entered_at')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <hr>

    <h4>💚 Kondisi Kesehatan</h4>

    <label class="check" style="margin-top:10px">
        <input type="checkbox" name="steril" value="1"
            <?= old('steril', $pet->steril) ? 'checked' : '' ?>>
        Sudah steril
    </label>

    <p style="font-size:12px;color:#777">
        Informasi kesehatan tambahan dapat dikelola melalui menu Kesehatan.
    </p>

    <hr>

    <h4>📝 Deskripsi Hewan</h4>

    <label for="description">Cerita dan karakter hewan</label>
    <textarea id="description" name="description" rows="5"
              placeholder="Ceritakan karakter, kebiasaan, makanan favorit, dan kondisi hewan..."><?= e(old('description', $pet->description)) ?></textarea>

    <?php if ($errors->has('description')): ?>
        <div class="err"><?= e($errors->first('description')) ?></div>
    <?php endif; ?>

    <div class="actions" style="margin-top:20px">
        <button class="btn" type="submit">
            <?= $pet->exists ? 'Simpan Perubahan' : 'Tambah Hewan' ?>
        </button>

        <a class="btn o" href="<?= e(route('shelter.pets.index')) ?>">
            Batal
        </a>
    </div>

</form>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
