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
    <h3><?= $pet->exists ? 'Ubah' : 'Tambah' ?> Hewan</h3>

    <form class="f form-wrap" method="POST"
          enctype="multipart/form-data"
          action="<?= e($pet->exists ? route('shelter.pets.update', $pet) : route('shelter.pets.store')) ?>">
        <?= csrf_field() ?>
        <?php if ($pet->exists): ?>
            <?= method_field('PUT') ?>
        <?php endif; ?>

        <h4>Foto Profil Hewan</h4>

        <?php if ($pet->photo): ?>
            <div style="margin-bottom:15px">
                <img src="<?= e(asset('storage/'.$pet->photo)) ?>"
                     alt="Foto <?= e($pet->name) ?>"
                     style="width:150px;height:150px;object-fit:cover;border-radius:15px">
            </div>
        <?php endif; ?>

        <label for="photo">Upload Foto Hewan</label>
        <input id="photo" type="file" name="photo"
               accept=".jpg,.jpeg,.png,.webp">
        <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

        <?php if ($errors->has('photo')): ?>
            <div class="err"><?= e($errors->first('photo')) ?></div>
        <?php endif; ?>

        <hr>

        <h4>Informasi Hewan</h4>

        <div class="form-row">
            <div>
                <label for="name">Nama hewan</label>
                <input id="name" name="name" value="<?= e(old('name', $pet->name)) ?>">
                <?php if ($errors->has('name')): ?><div class="err"><?= e($errors->first('name')) ?></div><?php endif; ?>
            </div>
            <div>
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category->id) ?>" <?= old('category_id', $pet->category_id) == $category->id ? 'selected' : '' ?>>
                            <?= e($category->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($errors->has('category_id')): ?><div class="err"><?= e($errors->first('category_id')) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="breed">Ras hewan</label>
                <input id="breed" name="breed" value="<?= e(old('breed', $pet->breed)) ?>"
                       placeholder="Contoh: Persia, Anggora">
            </div>
            <div>
                <label for="age_months">Umur (bulan)</label>
                <input id="age_months" type="number" name="age_months" min="1"
                       value="<?= e(old('age_months', $pet->age_months)) ?>">
                <?php if ($errors->has('age_months')): ?><div class="err"><?= e($errors->first('age_months')) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="male" <?= old('gender', $pet->gender) === 'male' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="female" <?= old('gender', $pet->gender) === 'female' ? 'selected' : '' ?>>Perempuan</option>
                </select>
                <?php if ($errors->has('gender')): ?><div class="err"><?= e($errors->first('gender')) ?></div><?php endif; ?>
            </div>
            <div>
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (['tersedia', 'diproses', 'teradopsi'] as $status): ?>
                        <option value="<?= e($status) ?>" <?= old('status', $pet->status) === $status ? 'selected' : '' ?>>
                            <?= e(ucfirst($status)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($errors->has('status')): ?><div class="err"><?= e($errors->first('status')) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="emoji">Emoji</label>
                <input id="emoji" name="emoji" value="<?= e(old('emoji', $pet->emoji)) ?>"
                       placeholder="🐱">
                <?php if ($errors->has('emoji')): ?><div class="err"><?= e($errors->first('emoji')) ?></div><?php endif; ?>
            </div>
            <div>
                <label for="entered_at">Tanggal masuk</label>
                <input id="entered_at" type="date" name="entered_at"
                       value="<?= e(old('entered_at', $pet->entered_at?->format('Y-m-d'))) ?>">
                <?php if ($errors->has('entered_at')): ?><div class="err"><?= e($errors->first('entered_at')) ?></div><?php endif; ?>
            </div>
        </div>

        <label for="steril">Kondisi kesehatan</label>
        <label class="check" style="margin-top:10px">
            <input type="checkbox" name="steril" value="1"
                   <?= old('steril', $pet->steril) ? 'checked' : '' ?>>
            Sudah steril
        </label>

        <label for="description" style="margin-top:18px">Deskripsi dan kondisi hewan</label>
        <textarea id="description" name="description" rows="5"
                  placeholder="Ceritakan karakter, kebiasaan, kondisi, dan informasi penting hewan..."><?= e(old('description', $pet->description)) ?></textarea>
        <?php if ($errors->has('description')): ?><div class="err"><?= e($errors->first('description')) ?></div><?php endif; ?>

        <div class="actions" style="margin-top:18px">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn o" href="<?= e(route('shelter.pets.index')) ?>">Batal</a>
        </div>
    </form>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
