<?php
$title = 'Pengaturan - PAWPAL';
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
        <h3>Pengaturan</h3>
    </div>

    <div class="wide" style="max-width:640px;padding:20px">
        <form class="f" method="POST" action="<?= e(route('settings.update')) ?>">
            <?= csrf_field() ?>
            <?= method_field('PUT') ?>

            <label for="current_password">Password saat ini</label>
            <input id="current_password" type="password" name="current_password">
            <?php if ($errors->has('current_password')): ?>
                <div class="err"><?= e($errors->first('current_password')) ?></div>
            <?php endif; ?>

            <label for="password">Password baru</label>
            <input id="password" type="password" name="password">
            <?php if ($errors->has('password')): ?>
                <div class="err"><?= e($errors->first('password')) ?></div>
            <?php endif; ?>

            <label for="password_confirmation">Konfirmasi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation">

            <button class="btn" type="submit">Ubah password</button>
        </form>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
