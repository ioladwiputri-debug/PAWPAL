<?php
$title = ($category->exists ? 'Ubah' : 'Tambah').' Kategori - Admin PAWPAL';
ob_start();
?>
    <a href="<?= e(route('admin.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('admin.accounts.index')) ?>">Daftar Akun</a>
    <a class="on" href="<?= e(route('admin.categories.index')) ?>">Kategori</a>
    <a href="<?= e(route('admin.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('admin.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3><?= $category->exists ? 'Ubah' : 'Tambah' ?> Kategori</h3>
        <div class="actions">
            <a class="btn o" href="<?= e(route('admin.dashboard')) ?>">&larr; Dashboard</a>
            <a class="btn o" href="<?= e(route('admin.categories.index')) ?>">&larr; Daftar Kategori</a>
        </div>
    </div>

    <div class="wide form-wrap" style="max-width:520px">
        <form method="POST"
              action="<?= e($category->exists ? route('admin.categories.update', $category) : route('admin.categories.store')) ?>">
            <?= csrf_field() ?>
            <?php if ($category->exists): ?>
                <?= method_field('PUT') ?>
            <?php endif; ?>

            <label for="name" style="font-size:14px;font-weight:600;color:var(--mute)">Nama kategori</label>
            <input id="name" name="name" value="<?= e(old('name', $category->name)) ?>" class="field">
            <?php if ($errors->has('name')): ?>
                <p class="err"><?= e($errors->first('name')) ?></p>
            <?php endif; ?>

            <div class="actions" style="margin-top:16px">
                <button class="btn" type="submit">Simpan</button>
                <a href="<?= e(route('admin.categories.index')) ?>" class="btn o">Batal</a>
            </div>
        </form>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
