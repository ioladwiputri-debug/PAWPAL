<?php
$title = ($user->exists ? 'Ubah' : 'Tambah').' Akun - PAWPAL';
ob_start();
?>
    <a href="<?= e(route('admin.dashboard')) ?>">Dashboard</a>
    <a class="on" href="<?= e(route('admin.accounts.index')) ?>">Daftar Akun</a>
    <a href="<?= e(route('admin.categories.index')) ?>">Kategori</a>
    <a href="<?= e(route('admin.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('admin.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <h3><?= $user->exists ? 'Ubah' : 'Tambah' ?> Akun</h3>

    <form class="f form-wrap" method="POST"
          action="<?= e($user->exists ? route('admin.accounts.update', $user) : route('admin.accounts.store')) ?>">
        <?= csrf_field() ?>
        <?php if ($user->exists): ?>
            <?= method_field('PUT') ?>
        <?php endif; ?>

        <label for="name">Nama lengkap</label>
        <input id="name" name="name" value="<?= e(old('name', $user->name)) ?>">
        <?php if ($errors->has('name')): ?><div class="err"><?= e($errors->first('name')) ?></div><?php endif; ?>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= e(old('email', $user->email)) ?>">
        <?php if ($errors->has('email')): ?><div class="err"><?= e($errors->first('email')) ?></div><?php endif; ?>

        <label for="role">Role</label>
        <select id="role" name="role">
            <?php foreach (['admin', 'shelter', 'adopter'] as $role): ?>
                <option value="<?= e($role) ?>" <?= old('role', $user->role) === $role ? 'selected' : '' ?>><?= e(ucfirst($role)) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if ($errors->has('role')): ?><div class="err"><?= e($errors->first('role')) ?></div><?php endif; ?>

        <label for="password">Password <?= $user->exists ? '(kosongkan jika tidak diubah)' : '' ?></label>
        <input id="password" type="password" name="password">
        <?php if ($errors->has('password')): ?><div class="err"><?= e($errors->first('password')) ?></div><?php endif; ?>

        <div class="actions" style="margin-top:8px">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn o" href="<?= e(route('admin.accounts.index')) ?>">Batal</a>
        </div>
    </form>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
