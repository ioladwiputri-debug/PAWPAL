<?php
$title = 'Profile - PAWPAL';
ob_start();
?>
    <a class="<?= request()->routeIs('dashboard') ? 'on' : '' ?>" href="<?= e(route('dashboard')) ?>">Dashboard</a>
    <a class="<?= request()->routeIs('profile.*') ? 'on' : '' ?>" href="<?= e(route('profile.edit')) ?>">Profile</a>
    <a class="<?= request()->routeIs('settings.*') ? 'on' : '' ?>" href="<?= e(route('settings.edit')) ?>">Pengaturan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Profile</h3>
    </div>

    <div class="wide" style="max-width:640px;padding:20px">
        <form class="f" method="POST" action="<?= e(route('profile.update')) ?>">
            <?= csrf_field() ?>
            <?= method_field('PUT') ?>

            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="<?= e(old('name', auth()->user()->name)) ?>">
            <?php if ($errors->has('name')): ?>
                <div class="err"><?= e($errors->first('name')) ?></div>
            <?php endif; ?>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e(old('email', auth()->user()->email)) ?>">
            <?php if ($errors->has('email')): ?>
                <div class="err"><?= e($errors->first('email')) ?></div>
            <?php endif; ?>

            <label for="role">Peran</label>
            <input id="role" type="text" value="<?= e(ucfirst(auth()->user()->role)) ?>" disabled>

            <button class="btn" type="submit">Simpan perubahan</button>
        </form>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
